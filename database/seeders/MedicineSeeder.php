<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('medicines')->insert([
            [
                'name'          => 'OBH Combi Anak',
                'price'         => 19800,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

            [
                'name'          => 'Sanmol Paracetamol',
                'price'         => 17000,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Proris',
                'price'         => 35289,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Bisolvon Kids',
                'price'         => 58759,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Sanmol Paracetamol',
                'price'         => 17000,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Bye Bye Fever',
                'price'         => 12400,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Neurobion Forte',
                'price'         => 55000,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Imboost Force',
                'price'         => 90500,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],

                        [
                'name'          => 'Tolak Angin',
                'price'         => 3500,
                'stock'         => 1000,
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
