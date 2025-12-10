<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * HALAMAN DAFTAR TRANSAKSI
     */
    public function index()
    {
        $transactions = Transaction::with(['patient', 'doctor'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('cashier.transactions.index', compact('transactions'));
    }

    /**
     * HALAMAN DETAIL TRANSAKSI
     */
    public function show($id)
    {
        $transaction = Transaction::with(['details', 'patient', 'doctor'])->findOrFail($id);

        return view('cashier.transactions.show', compact('transaction'));
    }

    /**
     * PROSES PEMBAYARAN
     */
    public function pay($id, Request $request)
    {
        // $request->validate([
        //     'payment_amount' => 'required|numeric|min:0'
        // ]);

        $transaction = Transaction::findOrFail($id);

        if ($transaction->status == 'paid') {
            return redirect()->back()->with('error', 'Transaksi ini sudah dibayar.');
        }

        // if ($request->payment_amount < $transaction->total_amount) {
        //     return redirect()->back()->with('error', 'Nominal kurang dari total transaksi!');
        // }

        $transaction->update([
            'status' => 'paid'
        ]);

        return redirect()->route('cashier.transactions.index')
            ->with('success', 'Pembayaran berhasil!');
    }
}
