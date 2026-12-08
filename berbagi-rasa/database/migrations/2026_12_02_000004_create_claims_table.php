<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_id')->constrained('foods');
            $table->foreignId('user_id')->constrained();
            $table->string('code', 8)->unique();
            $table->enum('status', ['active', 'picked_up', 'no_show', 'cancelled', 'expired'])->default('active');
            $table->dateTime('expires_at');
            $table->dateTime('picked_up_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
