<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Spec: "untuk admin hanya dapat di registrasi secara manual (lewat
     * database)". This seeder is that manual registration - there is no
     * admin sign-up form anywhere in the app.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama_lengkap' => 'Pak Raja',
                'id_admin' => 'ADM-001',
                'password' => Hash::make('admin123'),
                'nomor_hp' => '081234567890',
                'role' => 'admin',
            ]
        );
    }
}
