<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'name_bn', 'name_en', 'description', 'description_bn', 'description_en'];

    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }
}
