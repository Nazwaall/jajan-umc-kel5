<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'buyer_id',
        'umkm_id',
        'subtotal',
        'handling_fee',
        'handling_fee_type',
        'handling_fee_value',
        'total_amount',
        'order_status',
        'payment_status',
        'payment_method',
        'pickup_time',
        'buyer_note',
        'rejection_reason',
        'cancellation_reason',
        'cancellation_status',
        'completed_at',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'handling_fee' => 'decimal:2',
        'handling_fee_value' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class, 'umkm_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }

    public function cancellationRequests()
    {
        return $this->hasMany(CancellationRequest::class, 'order_id');
    }

    public function latestCancellationRequest()
    {
        return $this->hasOne(CancellationRequest::class, 'order_id')->latestOfMany();
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, 'order_id')->latest();
    }

    public function refund()
    {
        return $this->hasOne(Refund::class, 'order_id');
    }
}
