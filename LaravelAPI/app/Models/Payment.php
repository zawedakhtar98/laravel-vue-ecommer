<?php

namespace App\Models;

use App\Support\TransactionNumber;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount',
        'gateway_payment_id',
        'gateway_order_id',
        'currency',
        'payment_mode',
        'transaction_no',
        'status',
        'meta',
        'gateway_response',
        'gateway_type',
    ];

    protected static function booted(): void
    {
        static::creating(function (Payment $payment) {
            $payment->transaction_no ??= TransactionNumber::generate();
        });
    }
}
