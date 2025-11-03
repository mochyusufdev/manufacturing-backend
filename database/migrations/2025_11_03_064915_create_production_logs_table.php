<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('production_orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['waiting', 'in_progress', 'completed'])->default('waiting');
            $table->timestamp('logged_at')->default(now());
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_logs');
    }
};
