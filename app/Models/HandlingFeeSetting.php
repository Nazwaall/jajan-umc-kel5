<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HandlingFeeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'fee_type',
        'fee_value',
        'is_active',
        'effective_at',
        'created_by',
    ];

    protected $casts = [
        'fee_value' => 'decimal:2',
        'is_active' => 'boolean',
        'effective_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function getActiveFee()
    {
        return self::where('is_active', true)->latest()->first() ?: new self([
            'fee_type' => 'fixed',
            'fee_value' => 2000.00,
            'is_active' => true,
        ]);
    }

    public function calculateFee($subtotal)
    {
        if ($this->fee_type === 'percentage') {
            return round(($subtotal * $this->fee_value) / 100, 2);
        }
        return (float) $this->fee_value;
    }
}
