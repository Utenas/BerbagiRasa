<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Berbagi Rasa',
            'email' => 'admin@berbagirasa.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $umkm = User::create([
            'name' => 'Bu Ani',
            'email' => 'umkm@berbagirasa.test',
            'password' => 'password123',
            'role' => 'umkm',
        ]);

        Business::create([
            'user_id' => $umkm->id,
            'name' => 'Warung Contoh Bu Ani',
            'address' => 'Jl. Contoh No. 1, Banjarmasin',
            'latitude' => -3.3194000,
            'longitude' => 114.5906000,
            'open_time' => '08:00',
            'close_time' => '21:00',
            'description' => 'Warung contoh untuk uji coba.',
            'verification_status' => 'verified',
        ]);

        User::create([
            'name' => 'Zar Pengguna',
            'email' => 'user@berbagirasa.test',
            'password' => 'password123',
            'role' => 'user',
        ]);
    }
}
