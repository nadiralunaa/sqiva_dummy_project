<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Procedure;
use App\Models\Medicine;
use App\Models\Transaction;
use App\Models\TransactionDetail;

class ConsultationController extends Controller
{
    /**
     * FORM KONSULTASI (UNTUK DOKTER)
     */
    public function form($appointment_id)
    {
        // FIX: ambil appointment berdasarkan PK yg benar
        $appointment = Appointment::with(['patient', 'doctor'])
            ->where('appointment_id', $appointment_id) // gunakan PK yg KETUA pakai
            ->firstOrFail();

        $procedures = Procedure::all();
        $medicines  = Medicine::all();

        /**
         * FIX VIEW PATH
         * Lokasi file harus:
         * resources/views/doctor/consultation/form.blade.php
         */
        return view('doctors.consultation.form', compact(
            'appointment',
            'procedures',
            'medicines'
        ));
    }

    /**
     * SUBMIT KONSULTASI + BUAT TRANSAKSI
     */
    public function submit(Request $request, $appointment_id)
    {
        $request->validate([
            'diagnosis'    => 'required',
            'procedure_id' => 'nullable',
            'medicine_id'  => 'nullable',
        ]);

        // Ambil appointment
        $appointment = Appointment::where('appointment_id', $appointment_id)
            ->with('doctor')
            ->firstOrFail();

        // SIMPAN DIAGNOSIS
        $appointment->update([
            'diagnosis' => $request->diagnosis,
            'status'    => 'done',
        ]);

        // FEE DOKTER
        $doctorFee = $appointment->doctor->fee;

        // TRANSACTION HEADER
        $transaction = Transaction::create([
            'appointment_id' => $appointment->appointment_id,
            'patient_id'     => $appointment->patient_id,
            'doctor_id'      => $appointment->doctor_id,
            'doctor_fee'     => $doctorFee,
            'total_amount'   => 0,
            'status'         => 'unpaid',
        ]);

        $totalDetail = 0;

        // SIMPAN PROSEDUR (LIST JSON)
        $procedures = json_decode($request->procedure_id, true);

        if (!empty($procedures)) {
            foreach ($procedures as $procId) {

                $procedure = Procedure::where('procedure_id', $procId)->firstOrFail();

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'item_type'      => 'procedure',
                    'item_id'        => $procedure->procedure_id,
                    'quantity'       => 1,
                    'price'          => $procedure->fee,
                    'subtotal'       => $procedure->fee,
                ]);

                $totalDetail += $procedure->fee;
            }
        }

        // SIMPAN OBAT (JSON)
        $medicines = json_decode($request->medicine_id, true);

        if (!empty($medicines)) {
            foreach ($medicines as $item) {

                $medicine = Medicine::where('medicine_id', $item["id"])->firstOrFail();

                $qty = intval($item["qty"]);
                $price = $medicine->price;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'item_type'      => 'medicine',
                    'item_id'        => $medicine->medicine_id,
                    'quantity'       => $qty,
                    'price'          => $price,
                    'subtotal'       => $price * $qty,
                ]);

                // KURANGI STOK
                $medicine->decrement('stock', $qty);

                $totalDetail += $price * $qty;
            }
        }

        // UPDATE TOTAL
        $transaction->update([
            'total_amount' => $totalDetail + $doctorFee
        ]);

        // PANGGIL PASIEN BERIKUTNYA
        $this->callNextPatient($appointment);

        return redirect()->route('doctor.appointments.index')
            ->with('success', 'Konsultasi selesai dan transaksi berhasil dibuat.');
    }

    /**
     * PANGGIL PASIEN BERIKUTNYA
     */
    private function callNextPatient($appointment)
    {
        $next = Appointment::where('doctor_id', $appointment->doctor_id)
            ->where('appointment_date', $appointment->appointment_date)
            ->where('queue_number', '>', $appointment->queue_number)
            ->where('status', 'pending')
            ->orderBy('queue_number', 'asc')
            ->first();

        if ($next) {
            $next->update(['status' => 'on_progress']);
        }
    }
}
