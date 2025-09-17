<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'total_amount',
    'status',
    'payment_method',
    'payment_status',
    'stripe_payment_intent_id',
    'shipping_email',
    'shipping_phone',
    'shipping_first_name',
    'shipping_last_name',
    'shipping_address_line_1',
    'shipping_city',
    'shipping_state',
    'shipping_postal_code',
    'shipping_country',
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
