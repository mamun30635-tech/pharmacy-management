<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'name_bn',
        'name_en',
        'generic_name',
        'dosage_form',
        'strength',
        'manufacturer',
        'indication_en',
        'indication_bn',
        'batch_no',
        'expiry_date',
        'purchase_price',
        'sale_price',
        'stock_qty',
        'alert_qty',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
