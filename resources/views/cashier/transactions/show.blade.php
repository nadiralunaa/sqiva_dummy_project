@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container py-4">

    <a href="{{ route('cashier.transactions.index') }}" class="btn btn-secondary mb-3">
        &laquo; Kembali
    </a>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0">Detail Transaksi</h5>
        </div>

        <div class="card-body">
            <p><strong>Pasien:</strong> {{ $transaction->patient->name }}</p>
            <p><strong>Dokter:</strong> {{ $transaction->doctor->user->name }}</p>
            <p><strong>Status:</strong>
                @if($transaction->status == 'paid')
                    <span class="badge bg-success">Lunas</span>
                @else
                    <span class="badge bg-warning text-dark">Belum Bayar</span>
                @endif
            </p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Rincian Item</h5>
        </div>

        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Jenis</th>
                        <th>Nama</th>
                        <th>Harga Satuan</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $d)
                        <tr>
                            <td>{{ ucfirst($d->item_type) }}</td>
                            <td>
                                @if($d->item_type == 'medicine')
                                    {{ $d->item->name }}
                                @else
                                    {{ $d->item->nama }}
                                @endif
                            </td>
                            <td>Rp{{ number_format($d->price, 0, ',', '.') }}</td>
                            <td>{{ $d->quantity }}</td>
                            <td>Rp{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach

                    <tr class="table-light">
                        <td colspan="4" class="text-end fw-bold">Fee Dokter</td>
                        <td class="fw-bold">
                            Rp{{ number_format($transaction->doctor_fee, 0, ',', '.') }}
                        </td>
                    </tr>

                    <tr class="table-dark">
                        <td colspan="4" class="text-end fw-bold">TOTAL</td>
                        <td class="fw-bold text-white">
                            Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

    {{-- FORM PEMBAYARAN --}}
    @if($transaction->status == 'unpaid')
        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h5 class="mb-0">Pembayaran</h5>
            </div>

            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('cashier.transactions.pay', $transaction->id) }}" method="POST">
                    @csrf

                    {{-- <div class="mb-3">
                        <label class="form-label">Nominal Pembayaran</label>
                        <input type="number" name="payment_amount"
                               class="form-control" required>
                    </div> --}}

                    <button class="btn btn-success px-4">Bayar</button>
                </form>
            </div>
        </div>
    @endif

</div>
@endsection
