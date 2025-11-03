<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\ProductionLogSeeder;
use Database\Seeders\ProductionOrderSeeder;
use Database\Seeders\PersonalAccessTokenSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProductSeeder::class,
            ProductionPlanSeeder::class,
            ProductionOrderSeeder::class,
            ProductionLogSeeder::class,
            PersonalAccessTokenSeeder::class,
        ]);
    }
}
