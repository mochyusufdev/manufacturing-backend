<?php

namespace App\Models;

use App\Models\User;
use App\Models\ProductionOrder;
use Illuminate\Database\Eloquent\Model;

class ProductionLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'user_id',
        'status',
        'logged_at',
    ];

    public function order()
    {
        return $this->belongsTo(ProductionOrder::class, 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
