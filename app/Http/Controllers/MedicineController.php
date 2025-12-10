<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MedicineController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth');
        // nanti bisa dibatasi role admin saja
        // $this->middleware('role:admin');
    }

    public function index()
    {
        $medicines = Medicine::orderBy('name')->paginate(10);

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'name'  => [
                'required',
                'string',
                'max:150',
                Rule::unique('medicines')->where(function ($query) {
                    return $query->whereRaw('LOWER(name) = LOWER(?)', [request()->name]);
                })
            ], // Validasi nama obat unik (case-insensitive)
            'price' => ['required', 'integer', 'min:100'], // Validasi harga tidak boleh kurang dari 100
            'stock' => ['required', 'integer', 'min:1'], // Validasi stok tidak boleh 0
        ], [
            'name.unique' => 'Nama obat sudah ada. Silakan pilih nama lain.' // Pesan error khusus
        ]);

        Medicine::create([
            'name'       => $request->name,
            'price'      => $request->price,
            'stock'      => $request->stock,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('medicines.index')
            ->with('success', 'Obat berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);

        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, $id)
    {
        $medicine = Medicine::findOrFail($id);

        // Validasi
        $request->validate([
            'name'  => [
                'required',
                'string',
                'max:150',
                Rule::unique('medicines')->where(function ($query) use ($medicine) {
                    return $query->whereRaw('LOWER(name) = LOWER(?)', [request()->name])
                        ->where('id', '!=', $medicine->id);
                })
            ], // Validasi nama obat unik (case-insensitive), kecuali yang sedang diedit
            'price' => ['required', 'integer', 'min:100'], // Validasi harga tidak boleh kurang dari 100
            'stock' => ['required', 'integer', 'min:1'], // Validasi stok tidak boleh 0
        ], [
            'name.unique' => 'Nama obat sudah ada. Silakan pilih nama lain.' // Pesan error khusus
        ]);

        $medicine->name       = $request->name;
        $medicine->price      = $request->price;
        $medicine->stock      = $request->stock;
        $medicine->updated_by = Auth::id();
        $medicine->save();

        return redirect()
            ->route('medicines.index')
            ->with('success', 'Obat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);

        $medicine->delete();

        return redirect()
            ->route('medicines.index')
            ->with('success', 'Obat berhasil dihapus.');
    }
}
