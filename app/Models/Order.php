<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'code',
        'customer_id',
        'cashier_id',
        'source',
        'table_number',
        'payment_method',
        'status',
        'subtotal',
        'service',
        'tax',
        'total',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'service' => 'integer',
        'tax' => 'integer',
        'total' => 'integer',
        'table_number' => 'integer',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}