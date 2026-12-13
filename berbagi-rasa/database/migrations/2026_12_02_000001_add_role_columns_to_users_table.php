<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'umkm', 'user'])->default('user')->after('password');
            $table->unsignedTinyInteger('violation_count')->default(0)->after('role');
            $table->unsignedTinyInteger('success_streak')->default(0)->after('violation_count');
            $table->dateTime('claim_blocked_until')->nullable()->after('success_streak');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'violation_count', 'success_streak', 'claim_blocked_until']);
        });
    }
};
