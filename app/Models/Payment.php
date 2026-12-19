<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'gateway_transaction_id',
        'payment_method',
        'payment_amount',
        'payment_status',
        'payment_instruction',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'payment_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function distributions()
    {
        return $this->hasMany(PaymentDistribution::class, 'payment_id');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class, 'payment_id');
    }

    public function histories()
    {
        return $this->hasMany(PaymentStatusHistory::class, 'payment_id')->latest();
    }
}
