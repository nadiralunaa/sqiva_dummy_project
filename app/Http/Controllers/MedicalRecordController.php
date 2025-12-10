<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    // LIST REKAM MEDIS DOKTER
    public function index()
    {
        $doctor = Auth::user()->doctor;

        $records = Appointment::with([
                'patient',
                'transaction.details'
            ])
            ->where('doctor_id', $doctor->doctor_id)
            ->where('status', 'done')
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);


        return view('doctors.records.index', compact('records'));
    }

    // DETAIL REKAM MEDIS
    public function show($appointment_id)
    {
        $record = Appointment::with([
                'patient',
                'doctor.user',
                'transaction.details'
            ])
            ->where('appointment_id', $appointment_id)
            ->firstOrFail();

        return view('doctors.records.show', compact('record'));
    }
}
