<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('patients')->insert([
            [
                'nik' => '3578123400000001',
                'name' => 'Ahmad Firdaus',
                'email' => 'ahmad@example.com',
                'gender' => 'male',
                'dob' => '1990-05-12',
                'phone' => '081234567890',
                'address' => 'Surabaya',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nik' => '3578123400000002',
                'name' => 'Siti Maulida',
                'email' => 'siti@example.com',
                'gender' => 'female',
                'dob' => '1995-09-03',
                'phone' => '082233445566',
                'address' => 'Sidoarjo',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nik' => '3578123400000003',
                'name' => 'Budi Hartono',
                'email' => 'budi@example.com',
                'gender' => 'male',
                'dob' => '1988-01-21',
                'phone' => '081333778899',
                'address' => 'Gresik',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nik' => '3578123400000004',
                'name' => 'Rina Septiana',
                'email' => 'rina@example.com',
                'gender' => 'female',
                'dob' => '2000-12-30',
                'phone' => '085612341234',
                'address' => 'Mojokerto',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nik' => '3578123400000005',
                'name' => 'Dewi Anggraini',
                'email' => 'dewi@example.com',
                'gender' => 'female',
                'dob' => '1992-03-15',
                'phone' => '081990887766',
                'address' => 'Malang',
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }

        public function paginatePatient(int $perPage = 6) : \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return Patient::paginate($perPage);
    }
}
