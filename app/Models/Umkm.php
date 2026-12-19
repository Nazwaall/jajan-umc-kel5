<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';

    protected $fillable = [
        'seller_id',
        'business_name',
        'description',
        'category',
        'address',
        'phone',
        'business_photo',
        'operating_hours',
        'opening_status',
        'verification_status',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'umkm_id');
    }

    public function activeProducts()
    {
        return $this->hasMany(Product::class, 'umkm_id')
            ->where('availability_status', 'available')
            ->where('stock', '>', 0);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'umkm_id');
    }
}
