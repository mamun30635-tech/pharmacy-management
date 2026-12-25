<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'name_bn', 'name_en', 'phone', 'email', 'address', 'address_bn', 'address_en', 'due_balance'];

    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }
}
