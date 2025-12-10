<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    /**
     * List semua dokter
     */
    public function index()
    {
        $doctors = Doctor::with(['user', 'specialization', 'room.clinic'])
            ->orderBy('doctor_id', 'desc')
            ->paginate(10);

        return view('doctors.index', compact('doctors'));
    }

    /**
     * Form tambah dokter.
     */
    public function create()
    {
        $specializations = Specialization::orderBy('nama_spesialisasi')->get();
        $rooms = Room::with('clinic')->orderBy('room_name')->get();

        return view('doctors.create', compact('specializations', 'rooms'));
    }

    /**
     * Generate kode dokter.
     */
    protected function generateDoctorCode(Specialization $spec): string
    {
        $count = Doctor::where('specialization_id', $spec->specialization_id)->count() + 1;
        return $spec->code . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Simpan dokter baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            // data user
            'name'          => 'required|string|max:150',
            'email'         => 'required|email|max:150|unique:users,email',
            'password'      => 'required|min:6',
            'gender'        => 'required|in:L,P',

            // data doctor
            'fee'               => 'required|numeric|min:0',
            'specialization_id' => 'required|exists:specializations,specialization_id',
            'room_id'           => 'required|exists:rooms,room_id',
        ]);

        // 1. Buat user dokter
        $user = User::create([
            'name'      => $request->name,
            'username'  => $request->name,
            'email'     => $request->email,
            'gender'    => $request->gender,
            'password'  => Hash::make($request->password),
            'role_id'   => 3,
        ]);

        // 2. Generate kode dokter
        $spec = Specialization::findOrFail($request->specialization_id);
        $code = $this->generateDoctorCode($spec);

        // 3. Simpan data dokter ke tabel doctor
        Doctor::create([
            'user_id'           => $user->id,
            'code'              => $code,
            'fee'               => $request->fee,
            'specialization_id' => $request->specialization_id,
            'room_id'           => $request->room_id,
            'created_by'        => Auth::id(),
            'updated_by'        => Auth::id(),
        ]);

        return redirect()->route('doctors.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    /**
     * Form edit dokter.
     */
    public function edit($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        $specializations = Specialization::orderBy('nama_spesialisasi')->get();
        $rooms = Room::with('clinic')->orderBy('room_name')->get();

        return view('doctors.edit', compact('doctor', 'specializations', 'rooms'));
    }

    /**
     * Update dokter.
     */
    public function update(Request $request, $id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);
        $user = $doctor->user;

        $request->validate([
            'name'          => "required|string|max:150",
            'email'         => "required|email|max:150|unique:users,email,{$user->id}",
            'gender'        => 'required|in:L,P',

            'fee'           => 'required|numeric|min:0',
            'specialization_id' => 'required|exists:specializations,specialization_id',
            'room_id'           => 'required|exists:rooms,room_id',
        ]);

        // 1. Update user
        $user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'gender' => $request->gender,
        ]);

        // 2. Update doctor
        if ($doctor->specialization_id != $request->specialization_id) {
            $spec = Specialization::findOrFail($request->specialization_id);
            $doctor->code = $this->generateDoctorCode($spec);
        }

        $doctor->fee               = $request->fee;
        $doctor->specialization_id = $request->specialization_id;
        $doctor->room_id           = $request->room_id;
        $doctor->updated_by        = Auth::id();
        $doctor->save();

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    /**
     * Hapus dokter (soft delete)
     */
    public function destroy($id)
    {
        $doctor = Doctor::with('user')->findOrFail($id);

        // TODO: Cek apakah dokter punya appointment aktif

        $doctor->delete();        // hapus detail dokter
        $doctor->user->delete();  // hapus user dokter

        return redirect()->route('doctors.index')->with('success', 'Dokter berhasil dihapus.');
    }
}
