<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class PersonalAccessTokenSeeder extends Seeder
{
    public function run(): void
    {
        $tokens = [
            [
                'tokenable_type' => 'App\\Models\\User',
                'tokenable_id' => 1, // Staff PPIC
                'name' => 'auth_tokens',
                'token' => hash('sha256', $plainTextToken1 = Str::random(40)),
                'abilities' => json_encode(['*']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tokenable_type' => 'App\\Models\\User',
                'tokenable_id' => 2, // Manager Produksi
                'name' => 'auth_tokens',
                'token' => hash('sha256', $plainTextToken2 = Str::random(40)),
                'abilities' => json_encode(['*']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tokenable_type' => 'App\\Models\\User',
                'tokenable_id' => 3, // Staff Produksi
                'name' => 'auth_tokens',
                'token' => hash('sha256', $plainTextToken3 = Str::random(40)),
                'abilities' => json_encode(['*']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($tokens as $token) {
            PersonalAccessToken::create($token);
        }

        echo "\n=== Sanctum Token Sample ===\n";
        echo "Staff PPIC: {$plainTextToken1}\n";
        echo "Manager Produksi: {$plainTextToken2}\n";
        echo "Staff Produksi: {$plainTextToken3}\n";
        echo "===========================\n";
    }
}
