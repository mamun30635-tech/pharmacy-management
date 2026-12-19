<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_name',
        'customer_phone',
        'subtotal',
        'discount',
        'total',
        'paid',
        'due',
        'payment_method',
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}
