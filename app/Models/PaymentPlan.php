<?php

namespace App\Models;

use Database\Factories\PaymentPlanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentPlan extends Model
{
    /** @use HasFactory<PaymentPlanFactory> */
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'type',
        'financer_name',
        'down_payment',
        'principal_amount',
        'total_payable',
        'installment_amount',
        'installment_count',
        'frequency',
        'start_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'down_payment' => 'decimal:2',
        'principal_amount' => 'decimal:2',
        'total_payable' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'start_date' => 'date',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(PaymentInstallment::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * The amount repaid against the plan's installments.
     *
     * The sale's down payment is excluded because total_payable
     * already holds only the balance left after it.
     */
    public function paidAmount(): float
    {
        return round((float) $this->installments->sum('paid_amount'), 2);
    }

    /**
     * The amount still owed on the plan. A cancelled plan owes nothing.
     */
    public function outstandingAmount(): float
    {
        if ($this->status === 'cancelled') {
            return 0;
        }

        return max(0, round((float) $this->total_payable - $this->paidAmount(), 2));
    }

    /**
     * Cancel the plan if it is still collecting payments.
     */
    public function cancelIfActive(): void
    {
        if ($this->isActive()) {
            $this->update(['status' => 'cancelled']);
        }
    }
}
