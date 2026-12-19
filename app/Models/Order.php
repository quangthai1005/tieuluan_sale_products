<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'user_id',
        'shipping_address_id',
        'province_id',
        'district_id',
        'ward_id',
        'order_code',
        'billing_full_name',
        'billing_email',
        'billing_address',
        'billing_telephone',
        'payment_method',
        'payment_status',
        'payment_transaction_no',
        'paid_at',
        'note',
        'shipping_fee',
        'total_amount',
        'coupon_code',
        'status',
        'cancel_reason',
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shippingAddress()
    {
        return $this->belongsTo(ShippingAddress::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
