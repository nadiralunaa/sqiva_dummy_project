<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClinicController extends Controller
{
    public function __construct()
    {
        // 
    }

    public function index()
    {
        $clinics = Clinic::orderBy('name')->paginate(10);

        return view('clinics.index', compact('clinics'));
    }

    public function create()
    {
        return view('clinics.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
        ]);

        Clinic::create([
            'name'       => $request->name,
            'address'    => $request->address,
            'phone'      => $request->phone,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('clinics.index')
            ->with('success', 'Clinic berhasil ditambahkan.');
    }

    public function edit(Clinic $clinic)
    {
        return view('clinics.edit', compact('clinic'));
    }

    public function update(Request $request, Clinic $clinic)
    {
        $request->validate([
            'name'    => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone'   => ['nullable', 'string', 'max:30'],
        ]);

        $clinic->update([
            'name'       => $request->name,
            'address'    => $request->address,
            'phone'      => $request->phone,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('clinics.index')
            ->with('success', 'Clinic berhasil diperbarui.');
    }

    public function destroy(Clinic $clinic)
    {
        // soft delete – nanti kalau ada relasi ke appointment bisa ditambah pengecekan di sini
        $clinic->delete();

        return redirect()
            ->route('clinics.index')
            ->with('success', 'Clinic berhasil dihapus.');
    }
}
