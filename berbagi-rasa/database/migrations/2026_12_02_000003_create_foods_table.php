<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->enum('type', ['food', 'drink']);
            $table->string('photo')->nullable();
            $table->unsignedSmallInteger('quantity_total');
            $table->unsignedSmallInteger('quantity_left');
            $table->text('note')->nullable();
            $table->dateTime('pickup_deadline');
            $table->enum('status', ['available', 'sold_out', 'closed'])->default('available');
            $table->timestamps();
            $table->index(['status', 'pickup_deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};
