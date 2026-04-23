<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * php artisan db:seed --class=UserSeeder
     *
     * Membuat akun demo: 1 admin + 3 customer.
     * Password semua akun: password123
     */
    public function run(): void
    {
        $users = [

            // ── ADMIN ────────────────────────────────────────────────
            [
                'name'     => 'Admin CyberGear',
                'email'    => 'admin@cybergear.com',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
                // Kolom Customer (nullable untuk admin)
                'notelepon'    => '081200000000',
                'gender'       => 'L',
                'tanggal_lahir'=> '1990-01-01',
            ],

            // ── CUSTOMER ─────────────────────────────────────────────
            [
                'name'     => 'Septian Nuril Arifin',
                'email'    => 'septian@mail.com',
                'password' => Hash::make('password123'),
                'role'     => 'customer',
                'notelepon'    => '081234567890',
                'gender'       => 'L',
                'tanggal_lahir'=> '2004-03-15',
            ],
            [
                'name'     => 'Raffi Putra',
                'email'    => 'raffi@mail.com',
                'password' => Hash::make('password123'),
                'role'     => 'customer',
                'notelepon'    => '085678901234',
                'gender'       => 'L',
                'tanggal_lahir'=> '2004-07-22',
            ],
            [
                'name'     => 'Hasan Huzaifi',
                'email'    => 'hasan@mail.com',
                'password' => Hash::make('password123'),
                'role'     => 'customer',
                'notelepon'    => '089012345678',
                'gender'       => 'L',
                'tanggal_lahir'=> '2003-11-08',
            ],

        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        $this->command->info('✓ ' . count($users) . ' user berhasil di-seed.');
        $this->command->line('  Login: <email> / password123');
    }
}