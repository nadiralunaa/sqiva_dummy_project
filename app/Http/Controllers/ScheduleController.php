<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Schedule;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Maatwebsite\Excel\Facades\Excel;


class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', Carbon::now()->month);
        $filterSpecialist = $request->input('specialist'); // specialist_id

        $startOfMonth = Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = Carbon::create($year, $month, 1)->endOfMonth();

        $raw = Schedule::with(['doctor.user'])
            ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                $q->whereDate('start_date', '<=', $endOfMonth)
                    ->whereDate('end_date', '>=', $startOfMonth);
            })
            ->when($filterSpecialist, function ($q) use ($filterSpecialist) {
                $q->whereHas('doctor', function ($d) use ($filterSpecialist) {
                    $d->where('specialization_id', $filterSpecialist);
                });
            })
            ->orderBy('doctor_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $groupedByDoctor = $raw->groupBy('doctor_id');
        $rowsArray = [];

        foreach ($groupedByDoctor as $doctorId => $items) {
            $doctor = $items->first()->doctor;

            $row = [
                'doctor_name' => $doctor->user->name ?? '-',
                'specialist'  => $doctor->specialist->name ?? '-', // tampilkan di tabel
                'start_date'  => $items->min('start_date'),
            ];

            foreach ($days as $day) {
                $slots = $items
                    ->where('day_of_week', $day)
                    ->map(function ($s) {
                        return Carbon::parse($s->start_time)->format('H:i')
                            . '-' .
                            Carbon::parse($s->end_time)->format('H:i');
                    })
                    ->implode(', ');

                $row[$day] = $slots ?: '-';
            }

            $rowsArray[] = $row;
        }

        // Pagination manual
        $page = request()->get('page', 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $paginator = new LengthAwarePaginator(
            array_slice($rowsArray, $offset, $perPage),
            count($rowsArray),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // 🔥 Ambil semua spesialis
        $allSpecialists = Specialization::all();

        return view('schedules.index', [
            'rows' => $paginator,
            'days' => $days,
            'selectedYear' => $year,
            'selectedMonth' => $month,
            'selectedSpecialist' => $filterSpecialist,
            'allSpecialists' => $allSpecialists,
        ]);
    }


    /*FORM CREATE*/
    public function create()
    {
        // get doctor along with user
        $doctors = Doctor::with('user')->get();

        return view('schedules.create', compact('doctors'));
    }

    /* STORE*/
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'  => 'required|exists:doctors,doctor_id',
            'day_of_week' => 'required|string',
            'start_time'  => [
                'required',
                'regex:/^([01]\d|2[0-3]):([0-5]\d)$/',
                'before:end_time'
            ],
            'end_time'    => [
                'required',
                'regex:/^([01]\d|2[0-3]):([0-5]\d)$/',
                'after:start_time'
            ],

            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
        ]);

        Schedule::create($request->all());

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    /*FORM EDIT*/
    public function edit($id)
    {
        $schedule = Schedule::with('doctor.user')->findOrFail($id);
        $doctors  = Doctor::with('user')->get();

        return view('schedules.edit', compact('schedule', 'doctors'));
    }

    /* UPDATE */
    public function update(Request $request, $id)
    {
        $request->validate([
            'doctor_id'  => 'required|exists:doctors,doctor_id',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time'   => 'required',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date',
        ]);

        $schedule = Schedule::findOrFail($id);
        $schedule->update($request->all());

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    /* DELETE*/
    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus');
    }

    public function importExcel(Request $request)
    {
        if (!$request->file('file')) {
            return back()->with('error', 'File tidak ditemukan');
        }

        $rows = Excel::toArray([], $request->file('file'))[0];

        // Regex validasi time: hanya 00:00 - 23:59
        $validTime = '/^([01]\d|2[0-3]):([0-5]\d)$/';

        // LOOP SETIAP BARIS EXCEL (mulai dari baris 2)
        for ($i = 1; $i < count($rows); $i++) {

            $row = $rows[$i];

            $kodeDokter = trim($row[0] ?? '');
            $namaDokter = trim($row[1] ?? '');

            if ($kodeDokter === '') continue; // Lewati baris kosong

            // Nama dokter wajib ada
            if ($namaDokter === "") {
                return back()->with('error', "Nama dokter wajib ada pada baris ke-" . ($i + 1));
            }

            // Ambil dokter berdasarkan KODE
            $doctor = Doctor::where('code', $kodeDokter)->first();
            if (!$doctor) {
                return back()->with('error', "Kode dokter {$kodeDokter} tidak ditemukan pada baris ke-" . ($i + 1));
            }

            // TANGGAL
            $startDate = $this->excelDateToDate($row[2] ?? null);
            $endDate   = $this->excelDateToDate($row[3] ?? null);

            $importedSchedules = [];
            $importedDays = [];

            $hariMapping = [
                'senin'  => $row[4]  ?? null,
                'selasa' => $row[5]  ?? null,
                'rabu'   => $row[6]  ?? null,
                'kamis'  => $row[7]  ?? null,
                'jumat'  => $row[8]  ?? null,
                'sabtu'  => $row[9]  ?? null,
                'minggu' => $row[10] ?? null,
            ];

            foreach ($hariMapping as $dayName => $times) {

                if (!$times || trim($times) === "") continue;

                $importedDays[] = $dayName;

                $ranges = explode(',', $times);

                foreach ($ranges as $range) {

                    $range = trim($range);
                    if ($range === "") continue;

                    // ===========================================
                    // VALIDASI FORMAT TIME (harus ada "-")
                    // ===========================================
                    if (!str_contains($range, '-')) {
                        return back()->with(
                            'error',
                            "Format waktu salah '{$range}' pada hari {$dayName} baris ke-" . ($i + 1)
                        );
                    }

                    [$startTime, $endTime] = explode('-', $range);

                    $startTime = trim($startTime);
                    $endTime   = trim($endTime);

                    // ===========================================
                    // VALIDASI FORMAT JAM (HH:MM)
                    // ===========================================
                    if (!preg_match($validTime, $startTime)) {
                        return back()->with(
                            'error',
                            "Format start time '{$startTime}' salah pada hari {$dayName}, baris ke-" . ($i + 1)
                        );
                    }

                    if (!preg_match($validTime, $endTime)) {
                        return back()->with(
                            'error',
                            "Format end time '{$endTime}' salah pada hari {$dayName}, baris ke-" . ($i + 1)
                        );
                    }

                    // ===========================================
                    // VALIDASI start < end
                    // ===========================================
                    if (strtotime($startTime) >= strtotime($endTime)) {
                        return back()->with(
                            'error',
                            "Start time '{$startTime}' harus sebelum end time '{$endTime}' pada hari {$dayName}, baris ke-" . ($i + 1)
                        );
                    }

                    // ===========================================
                    // VALIDASI DURASI HARUS 2 JAM
                    // ===========================================
                    $diffInSeconds = strtotime($endTime) - strtotime($startTime);
                    $diffInHours = $diffInSeconds / 3600;

                    if ($diffInHours < 2) {
                        return back()->with(
                            'error',
                            "Durasi jadwal minimal harus 2 jam. Ditemukan {$startTime} - {$endTime} pada hari {$dayName}, baris ke-" . ($i + 1)
                        );
                    }

                    // ===========================================
                    // SIMPAN KE ARRAY IMPORT
                    // ===========================================
                    $importedSchedules[] = [
                        'day_of_week' => $dayName,
                        'start_date'  => $startDate,
                        'end_date'    => $endDate,
                    ];

                    // ===========================================
                    // INSERT OR UPDATE SCHEDULE
                    // ===========================================
                    Schedule::updateOrCreate(
                        [
                            'doctor_id'   => $doctor->doctor_id,
                            'day_of_week' => $dayName,
                            'start_time'  => $startTime,
                            'end_time'    => $endTime,
                            'start_date'  => $startDate,
                            'end_date'    => $endDate,
                        ],
                        [
                            'doctor_id'   => $doctor->doctor_id,
                            'day_of_week' => $dayName,
                            'start_time'  => $startTime,
                            'end_time'    => $endTime,
                            'start_date'  => $startDate,
                            'end_date'    => $endDate,
                        ]
                    );
                }
            }

            // ===========================================
            // DELETE JADWAL YANG TIDAK ADA DI FILE
            // ===========================================
            $existingSchedules = Schedule::where('doctor_id', $doctor->doctor_id)
                ->whereDate('start_date', $startDate)
                ->whereDate('end_date', $endDate)
                ->get();

            foreach ($existingSchedules as $old) {
                if (!in_array($old->day_of_week, $importedDays)) {
                    $old->delete();
                }
            }
        }

        return redirect()->back()->with('success', 'Import schedules berhasil!');
    }


    function excelDateToDate($value)
    {
        // Jika sudah format tanggal Y-m-d, langsung return
        if (preg_match('/\d{4}-\d{2}-\d{2}/', $value)) {
            return $value;
        }

        // Jika null atau empty
        if (!$value) return null;

        // Excel serial number → UNIX timestamp
        return date('Y-m-d', ($value - 25569) * 86400);
    }
}
