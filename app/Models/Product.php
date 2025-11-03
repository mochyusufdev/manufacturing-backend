<?php

namespace App\Models;

use App\Models\ProductionPlan;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'product_name',
        'varian_name',
        'description',
        'is_active',
    ];

    public function productionPlans()
    {
        return $this->hasMany(ProductionPlan::class, 'product_id');
    }
}
