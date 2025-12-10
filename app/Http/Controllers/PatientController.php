<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function __construct()
    {
        // 
    }

    // List + search by NIK
    public function index(Request $request)
    {
        $query = Patient::query()->orderBy('name');

        if ($request->filled('nik')) {
            $query->where('nik', 'like', '%' . $request->nik . '%');
        }

        $patients = $query->paginate(5);

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik'    => ['required', 'string', 'max:20', 'unique:patients,nik'],
            'name'   => ['required', 'string', 'max:150'],
            'email'  => ['nullable', 'email'],
            'gender' => ['required', 'in:male,female'],
            'dob'    => ['required', 'date'],
            'phone'  => ['nullable', 'string', 'max:30'],
            'address'=> ['nullable', 'string'],
        ]);

        Patient::create([
            'nik'       => $request->nik,
            'name'      => $request->name,
            'email'     => $request->email,
            'gender'    => $request->gender,
            'dob'       => $request->dob,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'created_by'=> Auth::id(),
            'updated_by'=> Auth::id(),
        ]);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Pasien baru berhasil didaftarkan.');
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.show', compact('patient'));
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $request->validate([
            'nik'    => ['required', 'string', 'max:20', 'unique:patients,nik,' . $patient->patient_id . ',patient_id'],
            'name'   => ['required', 'string', 'max:150'],
            'email'  => ['nullable', 'email'],
            'gender' => ['required', 'in:male,female'],
            'dob'    => ['required', 'date'],
            'phone'  => ['nullable', 'string', 'max:30'],
            'address'=> ['nullable', 'string'],
        ]);

        $patient->update([
            'nik'       => $request->nik,
            'name'      => $request->name,
            'email'     => $request->email,
            'gender'    => $request->gender,
            'dob'       => $request->dob,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'updated_by'=> Auth::id(),
        ]);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // ❌ Tidak ada destroy karena "nggak ada delete"
    public function destroy($id)
    {
        abort(404);
    }
}
