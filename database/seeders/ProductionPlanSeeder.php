<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\ProductionPlan;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $datePlan1 = Carbon::parse('2025-10-01')->setTime(8, 30, 0);
        $datePlan2 = Carbon::parse('2025-10-10')->setTime(9, 0, 0);
        $datePlan3 = Carbon::parse('2025-11-03')->setTime(10, 0, 0);

        $productionPlan = [
            [
                'product_id' => 1,
                'created_by' => 1,
                'approved_by' => 2,
                'planned_quantity' => 300,
                'duration_days' => 7,
                'approved_at' => $datePlan1->copy()->setTime(10, 0, 0),
                'deadline' => $datePlan1->copy()->addDays(7),
                'status' => 'processed',
                'created_at' => $datePlan1,
                'updated_at' => $datePlan1->copy()->setTime(10, 0, 0),
            ],
            [
                'product_id' => 2,
                'created_by' => 1,
                'approved_by' => 2,
                'planned_quantity' => 200,
                'duration_days' => 7,
                'approved_at' => $datePlan2->copy()->setTime(10, 30, 0),
                'deadline' => $datePlan2->copy()->addDays(7),
                'status' => 'processed',
                'created_at' => $datePlan2,
                'updated_at' => $datePlan2->copy()->setTime(10, 30, 0),
            ],
            [
                'product_id' => 3,
                'created_by' => 1,
                'approved_by' => null,
                'planned_quantity' => 120,
                'duration_days' => null,
                'approved_at' => null,
                'deadline' => null,
                'status' => 'waiting_approval',
                'created_at' => $datePlan2,
                'updated_at' => $datePlan2->copy()->setTime(10, 30, 0),
            ],
        ];

        foreach ($productionPlan as $plan) {
            ProductionPlan::create($plan);
        }
    }
}
