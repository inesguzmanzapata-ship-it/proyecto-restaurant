<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total', 'status', 'customer_name','customer_name', 'nit', 'cliente_id', 'payments'];
    protected $casts = [
    'payments' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

          public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
