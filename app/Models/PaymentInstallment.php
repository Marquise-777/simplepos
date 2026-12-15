<?php

namespace App\Models;

use Database\Factories\PaymentInstallmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentInstallment extends Model
{
    /** @use HasFactory<PaymentInstallmentFactory> */
    use HasFactory;

    protected $fillable = [
        'payment_plan_id',
        'due_date',
        'amount',
        'paid_amount',
        'status',
        'paid_at',
        'notification_read_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'notification_read_at' => 'datetime',
    ];

    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(PaymentPlan::class);
    }

    /**
     * The amount still owed on this installment.
     */
    public function remainingAmount(): float
    {
        return max(0, round((float) $this->amount - (float) $this->paid_amount, 2));
    }
}
