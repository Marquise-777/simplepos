<?php

namespace App\Http\Controllers;

use App\Models\PaymentInstallment;
use App\Models\PaymentPlan;
use App\Models\SalePayment;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditEmiController extends Controller
{
    public function index()
    {
        $shopId = auth()->user()->shop_id;

        $filter = request('filter');
        $search = request('search');

        /*
    |--------------------------------------------------------------------------
    | ALL PLANS — used for dashboard statistics
    |--------------------------------------------------------------------------
    */

        $allPlans = PaymentPlan::with('installments')
            ->whereHas('sale', function ($query) use ($shopId) {
                $query->where('shop_id', $shopId);
            })
            ->where('status', 'active')
            ->get();

        $outstanding = $allPlans->sum(fn (PaymentPlan $plan) => $plan->outstandingAmount());

        $dueToday = $allPlans->sum(function ($plan) {
            return $plan->installments
                ->where('due_date', today())
                ->whereIn('status', ['pending', 'partial'])
                ->sum(fn (PaymentInstallment $installment) => $installment->remainingAmount());
        });

        $overdue = $allPlans->sum(function ($plan) {
            return $plan->installments
                ->where('due_date', '<', today())
                ->whereIn('status', ['pending', 'partial', 'overdue'])
                ->sum(fn (PaymentInstallment $installment) => $installment->remainingAmount());
        });

        /*
    |--------------------------------------------------------------------------
    | PLANS — used for table
    |--------------------------------------------------------------------------
    */

        $plans = PaymentPlan::with([
            'sale.customer',
            'installments',
        ])
            ->whereHas('sale', function ($query) use ($shopId) {
                $query->where('shop_id', $shopId);
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('sale.customer', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filter === 'due', function ($query) {
                $query->where('status', 'active')->whereHas('installments', function ($q) {
                    $q->whereDate('due_date', today())
                        ->whereIn('status', ['pending', 'partial']);
                });
            })
            ->when($filter === 'overdue', function ($query) {
                $query->where('status', 'active')->whereHas('installments', function ($q) {
                    $q->whereDate('due_date', '<', today())
                        ->whereIn('status', ['pending', 'partial', 'overdue']);
                });
            })
            ->latest()
            ->get();

        return view('credit-emi.index', compact(
            'plans',
            'outstanding',
            'dueToday',
            'overdue'
        ));
    }

    public function show(PaymentPlan $paymentPlan)
    {
        $shopId = auth()->user()->shop_id;

        $paymentPlan->load([
            'sale.customer',
            'sale.payments',
            'installments',
        ]);

        abort_unless(
            $paymentPlan->sale->shop_id === $shopId,
            403
        );

        $paid = $paymentPlan->paidAmount();

        $outstanding = $paymentPlan->outstandingAmount();

        return view('credit-emi.show', compact(
            'paymentPlan',
            'paid',
            'outstanding'
        ));
    }

    public function updateDueDate(Request $request, PaymentInstallment $installment)
    {
        $request->validate([
            'due_date' => ['required', 'date'],
        ]);

        $installment->load('paymentPlan.sale');

        abort_unless(
            $installment->paymentPlan->sale->shop_id === auth()->user()->shop_id,
            403
        );

        // Paid installments should not have their due date changed.
        if ($installment->status === 'paid') {
            return response()->json([
                'message' => 'Paid installments cannot be rescheduled.',
            ], 422);
        }

        $dueDate = Carbon::parse($request->due_date);

        // Keep partial payments as partial.
        // For unpaid installments, update status according to the new date.
        $status = $installment->paid_amount > 0
            ? 'partial'
            : ($dueDate->isBefore(today()) ? 'overdue' : 'pending');

        $installment->update([
            'due_date' => $dueDate->toDateString(),
            'status' => $status,
            'notification_read_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'due_date' => $dueDate->format('d M Y'),
            'due_date_input' => $dueDate->format('Y-m-d'),
            'status' => $status,
            'message' => 'Due date updated successfully.',
        ]);
    }

    public function recordPayment(Request $request, PaymentPlan $paymentPlan)
    {
        $validated = $request->validate([
            'installment_id' => ['required', 'exists:payment_installments,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:cash,upi,bank,card,mixed'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $paymentPlan->load('sale');

        abort_unless(
            $paymentPlan->sale->shop_id === auth()->user()->shop_id,
            403
        );

        if (! $paymentPlan->isActive()) {
            return back()->with('error', 'Payments can only be recorded on an active plan.');
        }

        $amountCents = (int) round((float) $validated['amount'] * 100);

        $isRecorded = DB::transaction(function () use ($validated, $paymentPlan, $amountCents) {
            $installment = PaymentInstallment::where('id', $validated['installment_id'])
                ->where('payment_plan_id', $paymentPlan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $remainingCents = (int) round($installment->remainingAmount() * 100);

            if ($amountCents > $remainingCents) {
                return false;
            }

            SalePayment::create([
                'sale_id' => $paymentPlan->sale_id,
                'amount' => $amountCents / 100,
                'payment_method' => $validated['payment_method'],
                'paid_at' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            $isFullyPaid = $amountCents === $remainingCents;

            $installment->update([
                'paid_amount' => round((float) $installment->paid_amount + $amountCents / 100, 2),
                'status' => $isFullyPaid ? 'paid' : 'partial',
                'paid_at' => $isFullyPaid ? now() : null,
            ]);

            $hasUnpaidInstallments = $paymentPlan->installments()
                ->where('status', '!=', 'paid')
                ->exists();

            if (! $hasUnpaidInstallments) {
                $paymentPlan->update(['status' => 'completed']);
            }

            return true;
        });

        if (! $isRecorded) {
            return back()->with('error', 'Payment cannot be greater than the installment balance.');
        }

        ActivityLogger::log(
            'payment_received',
            'Payment of ₹'.number_format($amountCents / 100, 2)
                .' received for invoice '
                .$paymentPlan->sale->invoice_no
        );

        return back()->with(
            'success',
            'Payment recorded successfully.'
        );
    }
}
