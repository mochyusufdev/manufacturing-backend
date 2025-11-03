<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionOrder extends Model
{
    protected $fillable = [
        'plan_id',
        'start_date',
        'end_date',
        'actual_quantity',
        'reject_quantity',
        'status',
    ];

    public function plan()
    {
        return $this->belongsTo(ProductionPlan::class, 'plan_id');
    }

    public function logs()
    {
        return $this->hasMany(ProductionLog::class, 'order_id');
    }
}
