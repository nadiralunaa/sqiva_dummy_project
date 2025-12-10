<?php

namespace App\Http\Controllers;

use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProcedureController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        // kalau nanti ada middleware role:
        // $this->middleware('role:admin');
    }

    public function index()
    {
        $procedures = Procedure::orderBy('nama')->paginate(10);
        return view('procedures.index', compact('procedures'));
    }

    public function create()
    {
        return view('procedures.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => ['required', 'string', 'max:150'],
            'fee'         => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        Procedure::create([
            'nama'        => $request->nama,
            'fee'         => $request->fee,
            'description' => $request->description,
            'created_by'  => Auth::id(),
            'updated_by'  => Auth::id(),
        ]);

        return redirect()
            ->route('procedures.index')
            ->with('success', 'Prosedur berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $procedure = Procedure::findOrFail($id);
        return view('procedures.edit', compact('procedure'));
    }

    public function update(Request $request, $id)
    {
        $procedure = Procedure::findOrFail($id);

        $request->validate([
            'nama'        => ['required', 'string', 'max:150'],
            'fee'         => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $procedure->nama        = $request->nama;
        $procedure->fee         = $request->fee;
        $procedure->description = $request->description;
        $procedure->updated_by  = Auth::id();
        $procedure->save();

        return redirect()
            ->route('procedures.index')
            ->with('success', 'Prosedur berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $procedure = Procedure::findOrFail($id);
        // nanti kalau sudah dipakai di consultation_procedures,
        // bisa ditambahkan pengecekan di sini.

        $procedure->delete();

        return redirect()
            ->route('procedures.index')
            ->with('success', 'Prosedur berhasil dihapus.');
    }

     public function show($id)
    {
        $procedure = Procedure::findOrFail($id);
        return view('procedures.show', compact('procedure'));
    }

}
