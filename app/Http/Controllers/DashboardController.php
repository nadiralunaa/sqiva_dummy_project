<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Room;
use App\Models\Doctor;
use App\Models\Procedure;
use App\Models\Medicine;
use App\Models\Appointment;
use App\Models\Schedule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
    }

    public function index()
    {
        $today = Carbon::today('Asia/Jakarta');

        // hanya pakai fitur yang sudah ada
        $stats = [
            'clinics'    => Clinic::count(),
            'rooms'      => Room::count(),
            'doctors'    => Doctor::count(),
            'procedures' => Procedure::count(),
            'medicines'  => Medicine::count(),
        ];

        // Array hari dalam Bahasa Indonesia
        $days = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

        // Mendapatkan nama hari dalam bahasa Inggris
        $dayOfWeekEnglish = $today->format('l');

        // Mapping ke hari Bahasa Indonesia
        $dayMapping = [
            'Monday'    => 'senin',
            'Tuesday'   => 'selasa',
            'Wednesday' => 'rabu',
            'Thursday'  => 'kamis',
            'Friday'    => 'jumat',
            'Saturday'  => 'sabtu',
            'Sunday'    => 'minggu',
        ];

        // Mendapatkan hari dalam Bahasa Indonesia
        $dayOfWeek = $dayMapping[$dayOfWeekEnglish];

        // PAGINATION UNTUK PASIEN HARI INI
        $appointments = Appointment::whereDate('appointment_date', $today)
            ->with('doctor', 'patient')
            ->orderBy('appointment_date', 'asc')
            ->paginate(10, ['*'], 'appointments_page') // ← named pagination untuk memisahkan pagination
            ->withQueryString();

        // PAGINATION UNTUK DOKTER PRAKTEK HARI INI
        $schedules = Schedule::whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->where('day_of_week', $dayOfWeek)
            ->with('doctor')
            ->orderBy('start_time', 'asc')
            ->paginate(10, ['*'], 'schedules_page') // ← named pagination untuk memisahkan pagination
            ->withQueryString();

        // Hitung jumlah pasien
        $patientCount = $appointments->total(); // total dari pagination

        return view('dashboard', compact(
            'stats',
            'appointments',
            'schedules',
            'patientCount',
            'today'
        ));
    }
}
