<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\ProductionLog;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductionLogSeeder extends Seeder
{
    public function run(): void
    {
        $datePlan1 = Carbon::parse('2025-10-01')->setTime(8, 30, 0);
        $datePlan2 = Carbon::parse('2025-10-10')->setTime(9, 0, 0);

        $productionLog = [
            // 1
            ['order_id' => 1, 'user_id' => 3, 'status' => 'waiting', 'logged_at' => $datePlan1->copy()->setTime(10, 0, 0),],
            ['order_id' => 1, 'user_id' => 3, 'status' => 'in_progress', 'logged_at' => $datePlan1->copy()->setTime(10, 30, 0),],
            ['order_id' => 1, 'user_id' => 3, 'status' => 'completed', 'logged_at' => $datePlan1->copy()->addDays(6)->setTime(15, 0, 0),],
            // 2
            ['order_id' => 2, 'user_id' => 3, 'status' => 'waiting', 'logged_at' => $datePlan2->copy()->setTime(10, 30, 0)],
            ['order_id' => 2, 'user_id' => 3, 'status' => 'in_progress', 'logged_at' => $datePlan2->copy()->setTime(15, 0, 0)],
        ];

        foreach ($productionLog as $log) {
            ProductionLog::insert($log);
        }
    }
}
