<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialization;

class SpecializationSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['code' => 'UMUM', 'nama_spesialisasi' => 'Dokter Umum'],
            ['code' => 'INT',  'nama_spesialisasi' => 'Penyakit Dalam'],
            ['code' => 'ANAK', 'nama_spesialisasi' => 'Dokter Spesialis Anak'],
            ['code' => 'GIGI', 'nama_spesialisasi' => 'Dokter Gigi'],
        ];

        foreach ($data as $item) {
            Specialization::firstOrCreate(
                ['code' => $item['code']],
                ['nama_spesialisasi' => $item['nama_spesialisasi']]
            );
        }
    }
}
