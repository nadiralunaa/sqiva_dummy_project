<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Clinic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('clinic')
            ->orderBy('room_name')
            ->paginate(10);

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $clinics = Clinic::orderBy('name')->get();

        return view('rooms.create', compact('clinics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_name' => ['required', 'string', 'max:150'],
            'clinic_id' => ['required', 'exists:clinics,clinic_id'],
        ]);

        Room::create([
            'room_name'  => $request->room_name,
            'clinic_id'  => $request->clinic_id,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $clinics = Clinic::orderBy('name')->get();

        return view('rooms.edit', compact('room', 'clinics'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'room_name' => ['required', 'string', 'max:150'],
            'clinic_id' => ['required', 'exists:clinics,clinic_id'],
        ]);

        $room->update([
            'room_name'  => $request->room_name,
            'clinic_id'  => $request->clinic_id,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $room->delete(); // soft delete

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Room berhasil dihapus.');
    }
}
