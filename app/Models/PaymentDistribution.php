<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDistribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'recipient_type',
        'recipient_id',
        'distribution_amount',
        'gateway_fee',
        'settlement_status',
        'settled_at',
    ];

    protected $casts = [
        'distribution_amount' => 'decimal:2',
        'gateway_fee' => 'decimal:2',
        'settled_at' => 'datetime',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function umkm()
    {
        return $this->belongsTo(Umkm::class, 'recipient_id');
    }
}
