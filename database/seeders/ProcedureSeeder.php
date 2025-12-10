<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProcedureSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('procedures')->insert([
            [
                'nama'        => 'Konsultasi Dokter Umum',
                'fee'         => 100000,
                'description' => 'Pemeriksaan dan konsultasi dasar.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama'        => 'Konsultasi Dokter Spesialis',
                'fee'         => 200000,
                'description' => 'Pemeriksaan lanjutan dengan dokter spesialis.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama'        => 'USG Abdomen',
                'fee'         => 350000,
                'description' => 'Pemeriksaan organ internal menggunakan USG.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama'        => 'Tes Laboratorium Dasar',
                'fee'         => 250000,
                'description' => 'Tes darah lengkap dan urine rutin.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama'        => 'Nebulizer',
                'fee'         => 120000,
                'description' => 'Terapi nebulizer untuk masalah pernapasan.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama'        => 'Elektrokardiografi (EKG)',
                'fee'         => 300000,
                'description' => 'Pemeriksaan fungsi jantung menggunakan mesin EKG.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
