<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        /**
         * Data ini adalah “isi Excel” yang kamu punya,
         * kita tulis ulang sebagai array PHP.
         *
         * Format jam: "HH:MM-HH:MM"
         */
        $rows = [
            [
                'nama_dokter'        => 'dr. Kaisa Rana Maharani, Sp.A',
                'start_date'         => '2026-01-01',
                'end_date'           => '2026-03-31',
                'senin'              => '08:00-11:00',
                'selasa'             => null,
                'rabu'               => null,
                'kamis'              => null,
                'jumat'              => null,
                'sabtu'              => null,
                'minggu'             => null,
            ],
            [
                'nama_dokter'        => 'dr. Dinda Ayu Pratama, Sp.A',
                'start_date'         => '2026-01-01',
                'end_date'           => '2026-03-31',
                'senin'              => null,
                'selasa'             => '07:00-12:00',
                'rabu'               => null,
                'kamis'              => null,
                'jumat'              => null,
                'sabtu'              => null,
                'minggu'             => null,
            ],
            [
                'nama_dokter'        => 'dr. Nirmala Putri Wahyuni, Sp.A',
                'start_date'         => '2026-01-01',
                'end_date'           => '2026-03-31',
                'senin'              => null,
                'selasa'             => null,
                'rabu'               => '13:00-16:00',
                'kamis'              => null,
                'jumat'              => '08:00-11:00',
                'sabtu'              => null,
                'minggu'             => null,
            ],
            [
                'nama_dokter'        => 'dr. Farhan Aldi Nugraha, Sp.A',
                'start_date'         => '2026-01-01',
                'end_date'           => '2026-03-31',
                'senin'              => '08:00-10:00',
                'selasa'             => '14:00-17:00',
                'rabu'               => null,
                'kamis'              => null,
                'jumat'              => null,
                'sabtu'              => null,
                'minggu'             => null,
            ],
            [
                'nama_dokter'        => 'dr. R. Lisbeth Sihombing, Sp.A',
                'start_date'         => '2026-01-01',
                'end_date'           => '2026-03-31',
                'senin'              => null,
                'selasa'             => null,
                'rabu'               => '09:00-13:00',
                'kamis'              => '09:00-12:00',
                'jumat'              => null,
                'sabtu'              => null,
                'minggu'             => null,
            ],
        ];

        $dayMap = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        foreach ($rows as $row) {
            // cari dokter berdasarkan nama (harus sudah ada di tabel doctors)
            $doctor = Doctor::where('nama', $row['nama_dokter'])->first();

            if (! $doctor) {
                // kalau dokter belum ada, skip saja (atau bisa dd() untuk debug)
                continue;
            }

            foreach ($dayMap as $day) {
                $timeRange = $row[$day] ?? null;

                if (empty($timeRange)) {
                    continue; // tidak ada jadwal di hari ini
                }

                // pecah "08:00-11:00" menjadi start & end
                [$start, $end] = array_map('trim', explode('-', $timeRange));

                Schedule::create([
                    'doctor_id'  => $doctor->doctor_id,
                    'day_of_week'=> $day,               // senin/selasa/…
                    'start_time' => $start,             // "08:00"
                    'end_time'   => $end,               // "11:00"
                    'start_date' => $row['start_date'], // masa_berlaku_mulai
                    'end_date'   => $row['end_date'],   // boleh diabaikan kalau tidak dipakai
                ]);
            }
        }
    }
}
