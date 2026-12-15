<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\Subscription;
use App\Support\AdminActivity;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with('shop');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('shop', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('plan')) {
            $query->where('plan_name', $request->plan);
        }

        $subscriptions = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $shops = Shop::orderBy('name')->get();

        return view('admin.subscriptions.create', compact('shops'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shop_id' => ['required', 'exists:shops,id'],

            'plan_name' => [
                'required',
                'in:basic,standard,premium',
            ],

            'billing_cycle' => [
                'required',
                'in:monthly,quarterly,yearly',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'starts_at' => [
                'required',
                'date',
            ],

            'expires_at' => [
                'required',
                'date',
                'after:starts_at',
            ],

            'payment_method' => [
                'required',
                'in:cash,bank_transfer,upi,other',
            ],

            'payment_reference' => [
                'nullable',
                'string',
                'max:255',
            ],

            'paid_at' => [
                'nullable',
                'date',
            ],

            'admin_note' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ]);

        $subscription = Subscription::create([
            ...$validated,
            'status' => 'active',
        ]);

        // Make sure the shop itself is active.
        $subscription->shop()->update([
            'status' => 'active',
        ]);

        AdminActivity::log(
            'subscription.activated',
            "Activated {$subscription->plan_name} subscription for {$subscription->shop->name}.",
            $subscription->shop_id
        );

        return redirect()
            ->route('admin.subscriptions.index')
            ->with('success', 'Subscription activated successfully.');
    }
}
