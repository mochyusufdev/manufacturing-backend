<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\ProductionOrder;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductionOrderSeeder extends Seeder
{
    public function run(): void
    {
        $datePlan1 = Carbon::parse('2025-10-01')->setTime(8, 30, 0);
        $datePlan2 = Carbon::parse('2025-10-10')->setTime(9, 0, 0);

        $productionOrder = [
            [
                'plan_id' => 1,
                'start_date' => $datePlan1->copy(),
                'end_date' => $datePlan1->copy()->addDays(6),
                'actual_quantity' => 300,
                'reject_quantity' => 0,
                'status' => 'completed',
                'created_at' => $datePlan1->copy()->setTime(10, 0, 0),
                'updated_at' => $datePlan1->copy()->addDays(6),
            ],
            [
                'plan_id' => 2,
                'start_date' => $datePlan2,
                'end_date' => $datePlan2->copy()->addDays(4),
                'actual_quantity' => null,
                'reject_quantity' => null,
                'status' => 'in_progress',
                'created_at' => $datePlan2->copy()->setTime(10, 30, 0),
                'updated_at' => $datePlan2->copy()->setTime(15, 0, 0),
            ],
        ];

        foreach ($productionOrder as $order) {
            ProductionOrder::create($order);
        }
    }
}
