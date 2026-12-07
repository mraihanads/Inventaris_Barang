<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        /* ================= ADMIN ================= */
        User::updateOrCreate(
            ['email' => 'inventaris@gmail.com'],
            [
                'name' => 'Admin Inventaris',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'lokasi_barang_id' => null,
            ]
        );

        /* ================= STAF ================= */
        User::updateOrCreate(
            ['email' => 'staf1@gmail.com'],
            [
                'name' => 'Staf LAB 101',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 1,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf2@gmail.com'],
            [
                'name' => 'Staf LAB 102',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 2,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf3@gmail.com'],
            [
                'name' => 'Staf LAB 103',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 3,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf4@gmail.com'],
            [
                'name' => 'Staf LAB 104',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 4,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf5@gmail.com'],
            [
                'name' => 'Staf LAB 105',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 5,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf6@gmail.com'],
            [
                'name' => 'Staf LAB 106',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 6,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf7@gmail.com'],
            [
                'name' => 'Staf LAB 107',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 7,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf8@gmail.com'],
            [
                'name' => 'Staf LAB 108',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 8,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf9@gmail.com'],
            [
                'name' => 'Staf LAB 109',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 9,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf10@gmail.com'],
            [
                'name' => 'Staf LAB 110',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 10,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf11@gmail.com'],
            [
                'name' => 'Staf LAB 111',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 11,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf12@gmail.com'],
            [
                'name' => 'Staf LAB 112',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 12,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf13@gmail.com'],
            [
                'name' => 'Staf LAB 113',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 13,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf14@gmail.com'],
            [
                'name' => 'Staf LAB 114',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 14,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf15@gmail.com'],
            [
                'name' => 'Staf LAB 115',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 15,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf16@gmail.com'],
            [
                'name' => 'Staf LAB 116',
                'password' => Hash::make('123456'),
                'role' => 'staf',
                'lokasi_barang_id' => 16,
            ]
        );
    }
}
