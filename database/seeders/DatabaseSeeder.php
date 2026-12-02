<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed akun pengujian awal untuk masing-masing peran (Data Demo Pengujian).
     */
    public function run(): void
    {
        $demoAccounts = [
            [
                'email' => 'admin@tanicerdas.test',
                'name' => 'Administrator TaniCerdas (Demo)',
                'role' => UserRole::Admin,
                'phone' => '081200000001',
                'address' => 'Kantor Pusat TaniCerdas',
            ],
            [
                'email' => 'penyuluh@tanicerdas.test',
                'name' => 'Penyuluh Pertanian (Demo)',
                'role' => UserRole::Penyuluh,
                'phone' => '081200000002',
                'address' => 'Balai Penyuluhan Pertanian',
            ],
            [
                'email' => 'petani@tanicerdas.test',
                'name' => 'Budi Santoso (Petani Demo)',
                'role' => UserRole::Petani,
                'phone' => '081200000003',
                'address' => 'Desa Sukamaju',
            ],
        ];

        foreach ($demoAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role' => $account['role'],
                    'phone' => $account['phone'],
                    'address' => $account['address'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'password' => Hash::make('password'),
                ],
            );
        }
    }
}
