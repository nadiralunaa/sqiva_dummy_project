<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Patient;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * LIST APPOINTMENT
     */
    public function index()
    {
        $today = Carbon::today('Asia/Jakarta')->format('Y-m-d');

        $appointments = Appointment::with(['doctor.user', 'patient'])
            ->where('appointment_date', '>=', $today)
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10);

        return view('appointments.index', compact('appointments'));
    }


    /**
     * FORM CREATE APPOINTMENT
     */
    public function create()
    {
        // dokter = user yang punya role_id = 3
        $doctors = User::where('role_id', 3)->with('doctor')->get();
        //dd($doctors[1]->doctor);

        // pasien
        $patients = Patient::orderBy('name')->get();

        return view('appointments.create', compact('doctors', 'patients'));
    }

    /**
     * AUTO-GENERATE NOMOR ANTRIAN PER DOKTER
     */
    protected function generateQueueNumber($doctorId, $date)
    {
        $lastQueue = Appointment::where('doctor_id', $doctorId)
            ->where('appointment_date', $date)
            ->max('queue_number');

        return $lastQueue ? $lastQueue + 1 : 1;
    }

    /**
     * SIMPAN APPOINTMENT BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'         => 'required|exists:users,id',
            'patient_id'        => 'required|exists:patients,patient_id',
            'appointment_date'  => 'required|date',
        ]);

        // tentukan hari dari tanggal
        $mapHari = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            0 => 'minggu'
        ];

        $hariCarbon = $mapHari[Carbon::parse($request->appointment_date)->dayOfWeek];

        // ambil schedule sesuai hari
        $schedule = Schedule::where('doctor_id', $request->doctor_id)
            ->where('day_of_week', $hariCarbon)
            ->first();

        if (!$schedule) {
            return back()->with('error', 'Jadwal dokter tidak ditemukan.');
        }

        // hitung nomor antrian
        $queue = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->max('queue_number') + 1;

        if (!$queue) $queue = 1;

        // HITUNG WAKTU APPOINTMENT BERDASARKAN ANTRIAN x 10 MENIT
        $appointmentTime = Carbon::parse($schedule->start_time)
            ->addMinutes(($queue - 1) * 10)
            ->format('H:i');

        // pastikan tidak melewati jam akhir
        if ($appointmentTime > $schedule->end_time) {
            return back()->with('error', 'Kuota appointment sudah penuh pada tanggal ini.');
        }

        // simpan appointment
        Appointment::create([
            'doctor_id'        => $request->doctor_id,
            'patient_id'       => $request->patient_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $appointmentTime,
            'queue_number'     => $queue,
            'status'           => 'pending',
            'created_by'       => Auth::id(),
            'updated_by'       => Auth::id(),
            'schedule_id'      => $schedule->schedule_id
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment berhasil dibuat.');
    }


    /**
     * FORM EDIT
     */
    public function edit($id)
    {
        $appointment = Appointment::with(['doctor', 'patient'])->findOrFail($id);

        $doctors = User::where('role_id', 3)->with('doctor')->get();
        $patients = Patient::orderBy('name')->get();

        return view('appointments.edit', compact('appointment', 'doctors', 'patients'));
    }

    /**
     * UPDATE APPOINTMENT
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'doctor_id'         => 'required|exists:users,id',
            'patient_id'        => 'required|exists:patients,patient_id',
            'appointment_date'  => 'required|date',
            'appointment_time'  => 'required',
            'status'            => 'required|in:pending,on_process,done,cancelled',
        ]);

        $appointment = Appointment::findOrFail($id);

        // Jika dokter atau tanggal berubah → buat queue_number baru
        if (
            $appointment->doctor_id !== (int)$request->doctor_id ||
            $appointment->appointment_date !== $request->appointment_date
        ) {
            $appointment->queue_number =
                $this->generateQueueNumber($request->doctor_id, $request->appointment_date);
        }

        $appointment->update([
            'doctor_id'        => $request->doctor_id,
            'patient_id'       => $request->patient_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'status'           => $request->status,
            'updated_by'       => Auth::id(),
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment berhasil diperbarui.');
    }

    /**
     * HAPUS APPOINTMENT
     */
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment berhasil dihapus.');
    }

    public function getDates($doctorId)
    {
        $schedules = Schedule::where('doctor_id', $doctorId)->get();
        $dates = [];

        // Mapping Carbon → DB day_of_week
        $mapHari = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            0 => 'minggu'
        ];

        foreach ($schedules as $s) {

            $start = Carbon::parse($s->start_date);
            $end   = Carbon::parse($s->end_date ?? $s->start_date);

            while ($start->lte($end)) {

                // Skip tanggal yang sudah lewat
                if ($start->isPast()) {
                    $start->addDay();
                    continue;
                }

                $hariCarbon = $mapHari[$start->dayOfWeek];

                if ($hariCarbon === strtolower($s->day_of_week)) {
                    $dates[] = $start->format('Y-m-d');
                }

                $start->addDay();
            }
        }

        // Hilangkan duplikat & reset index array
        return response()->json(array_values(array_unique($dates)));
    }

    public function getTimes($doctorId, $date)
    {
        $tanggalDipilih = Carbon::parse($date);

        // Mapping Carbon → DB hari_of_week
        $mapHari = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            0 => 'minggu'
        ];

        $hariCarbon = $mapHari[$tanggalDipilih->dayOfWeek];

        // Ambil semua schedule dokter
        $schedules = Schedule::where('doctor_id', $doctorId)
            ->where('day_of_week', $hariCarbon)
            ->get();

        // Filter schedule yang masih aktif di rentang tanggal
        $validSchedules = $schedules->filter(function ($s) use ($tanggalDipilih) {

            $start = Carbon::parse($s->start_date);

            // Jika end_date null → jadwal hanya berlaku 1 hari
            $end   = $s->end_date ? Carbon::parse($s->end_date) : Carbon::parse($s->start_date);

            return $tanggalDipilih->betweenIncluded($start, $end);
        });

        // Jika tidak ada jadwal yang match rentang tanggal
        if ($validSchedules->isEmpty()) {
            return response()->json([]);
        }

        // Convert ke slot waktu
        $slots = $validSchedules->map(function ($s) {
            return Carbon::parse($s->start_time)->format('H:i') . ' - ' .
                Carbon::parse($s->end_time)->format('H:i');
        });

        return response()->json(array_values($slots->toArray()));
    }

    public function cancel(Request $request, $id)
    {
        $request->validate([
            'cancel_reason' => 'required|string|max:255'
        ]);

        $appointment = Appointment::findOrFail($id);

        $appointment->status = 'cancelled';
        $appointment->cancel_reason = $request->cancel_reason;
        $appointment->updated_by = Auth::id();

        $appointment->save();

        return redirect()->back()->with('success', 'Appointment berhasil dibatalkan.');
    }



    public function doctorAppointments()
    {
        $doctor = Auth::user()->doctor; // pastikan relasi user->doctor benar

        $today = Carbon::today('Asia/Jakarta')->format('Y-m-d');

        $appointments = Appointment::where('doctor_id', $doctor->doctor_id)
            ->where('appointment_date', '>=', $today)
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->orderBy('queue_number', 'asc')
            ->get();

        return view('doctors.appointments.index', compact('appointments'));
    }


    public function call($appointment_id)
    {
        $appointment = Appointment::findOrFail($appointment_id);

        // Ubah status jadi on_progress
        $appointment->update([
            'status' => 'on_progress',
        ]);

        return redirect()
            ->route('doctor.consultation.form', $appointment->appointment_id)
            ->with('success', 'Pasien dengan nomor antrian ' . $appointment->queue_number . ' dipanggil.');
    }

    public function doctorMedicalRecords()
    {
        $doctor = Auth::user()->doctor;

        $records = Appointment::with([
            'patient',
            'transaction.details.item', // prosedur & obat
        ])
            ->where('doctor_id', $doctor->doctor_id)
            ->where('status', 'selesai')
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('doctor.records.index', compact('records'));
    }
}
