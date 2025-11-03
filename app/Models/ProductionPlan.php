<?php

namespace App\Models;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductionOrder;
use Illuminate\Database\Eloquent\Model;

class ProductionPlan extends Model
{
    protected $fillable = [
        'product_id',
        'created_by',
        'approved_by',
        'planned_quantity',
        'duration_days',
        'approved_at',
        'deadline',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function productionOrder()
    {
        return $this->hasOne(ProductionOrder::class, 'plan_id');
    }
}
