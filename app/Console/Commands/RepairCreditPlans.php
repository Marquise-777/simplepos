<?php

namespace App\Console\Commands;

use App\Models\PaymentPlan;
use App\Models\Sale;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('app:repair-credit-plans {--apply : Write the corrections instead of only reporting them}')]
#[Description('Correct credit plan statuses left wrong by the old credit/EMI logic')]
class RepairCreditPlans extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $corrections = [];

        PaymentPlan::with(['sale' => fn ($query) => $query->withTrashed(), 'installments'])
            ->lazyById(200)
            ->each(function (PaymentPlan $plan) use (&$corrections) {
                [$expectedStatus, $reason] = $this->expectedStatus($plan);

                if ($expectedStatus !== $plan->status) {
                    $corrections[] = [
                        'plan' => $plan,
                        'to' => $expectedStatus,
                        'reason' => $reason,
                    ];
                }
            });

        $this->reportCorrections($corrections);
        $this->reportDraftPayments();

        if ($corrections === []) {
            return self::SUCCESS;
        }

        if (! $this->option('apply')) {
            $this->warn('Dry run: nothing was changed. Run again with --apply to write these corrections.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($corrections) {
            foreach ($corrections as $correction) {
                $correction['plan']->update(['status' => $correction['to']]);
            }
        });

        $this->info(count($corrections).' plan(s) corrected.');

        return self::SUCCESS;
    }

    /**
     * Work out the status a plan should have and why.
     *
     * @return array{0: string, 1: string}
     */
    private function expectedStatus(PaymentPlan $plan): array
    {
        $sale = $plan->sale;

        $isSaleClosed = $sale === null
            || $sale->trashed()
            || in_array($sale->status, ['draft', 'cancelled', 'refunded'], true);

        if ($plan->status === 'cancelled') {
            return ['cancelled', 'already cancelled'];
        }

        if ($isSaleClosed && $plan->status === 'active') {
            $saleState = match (true) {
                $sale === null => 'missing',
                $sale->trashed() => 'deleted',
                default => $sale->status,
            };

            return ['cancelled', "sale is {$saleState}"];
        }

        if ($isSaleClosed) {
            return [$plan->status, 'sale is closed'];
        }

        $hasUnpaidInstallments = $plan->installments->contains(
            fn ($installment) => $installment->status !== 'paid'
        );

        return $hasUnpaidInstallments
            ? ['active', 'has unpaid installments']
            : ['completed', 'all installments are paid'];
    }

    /**
     * @param  list<array{plan: PaymentPlan, to: string, reason: string}>  $corrections
     */
    private function reportCorrections(array $corrections): void
    {
        if ($corrections === []) {
            $this->info('All credit plan statuses are correct.');

            return;
        }

        $this->table(
            ['Plan', 'Shop', 'Invoice', 'Current', 'Correct', 'Reason'],
            array_map(fn (array $correction) => [
                $correction['plan']->id,
                $correction['plan']->sale?->shop_id ?? '-',
                $correction['plan']->sale?->invoice_no ?? '-',
                $correction['plan']->status,
                $correction['to'],
                $correction['reason'],
            ], $corrections),
        );
    }

    /**
     * List draft sales that recorded payments, for manual review.
     * These are never changed automatically because they are money records.
     */
    private function reportDraftPayments(): void
    {
        $drafts = Sale::where('status', 'draft')
            ->whereHas('payments')
            ->withSum('payments', 'amount')
            ->orderBy('id')
            ->get();

        if ($drafts->isEmpty()) {
            return;
        }

        $this->warn('Draft sales with recorded payments (review manually, not changed):');

        $this->table(
            ['Sale', 'Shop', 'Invoice', 'Paid'],
            $drafts->map(fn (Sale $sale) => [
                $sale->id,
                $sale->shop_id,
                $sale->invoice_no,
                number_format((float) $sale->payments_sum_amount, 2),
            ])->all(),
        );
    }
}
