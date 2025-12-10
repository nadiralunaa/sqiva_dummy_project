<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // ============================
        // 2 ADMIN
        // ============================
        DB::table('users')->insert([
            [
                'name'      => 'Admin Utama',
                'username'  => 'adminutama',
                'email'     => 'admin1@clinic.com',
                'password'  => Hash::make('password'),
                'role_id'   => 1, // admin
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'name'      => 'Admin Kedua',
                'username'  => 'admikedua',
                'email'     => 'admin2@clinic.com',
                'password'  => Hash::make('password'),
                'role_id'   => 1, // admin
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
        ]);

        // ============================
        // 1 RECEPTIONIST
        // ============================
        DB::table('users')->insert([
            'name'      => 'Receptionist',
            'username'  => 'receptionist',
            'email'     => 'receptionist@clinic.com',
            'password'  => Hash::make('password'),
            'role_id'   => 2, // receptionist
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        // ============================
        // 1 DOCTOR
        // ============================
        DB::table('users')->insert([
            'name'      => 'Dokter Umum',
            'username'  => 'dokterumum',
            'email'     => 'doctor@clinic.com',
            'password'  => Hash::make('password'),
            'role_id'   => 3, // doctor
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);

        // ============================
        // 1 CASHIER
        // ============================
        DB::table('users')->insert([
            'name'      => 'Cashier',
            'username'  => 'cashier',
            'email'     => 'cashier@clinic.com',
            'password'  => Hash::make('password'),
            'role_id'   => 4, // cashier
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }
}
