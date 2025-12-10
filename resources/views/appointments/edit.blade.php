@extends('layouts.app')

@section('content')
    <div class="container">

        <h3 class="mb-3">Edit Appointment</h3>

        <div class="card">
            <div class="card-body">

                {{-- FIX: gunakan appointment_id, bukan id --}}
                <form action="{{ route('appointments.update', ['appointment' => $appointment->appointment_id]) }}"
                    method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Dokter (READ ONLY) --}}
                    <div class="mb-3">
                        <label class="form-label">Dokter</label>
                        <input type="text" class="form-control"
                            value="{{ $appointment->doctor->user->name }} — ({{ $appointment->doctor->specialization->nama_spesialisasi ?? '-' }})"
                            disabled>

                        {{-- tetap kirim ke backend --}}
                        <input type="hidden" name="doctor_id" value="{{ $appointment->doctor_id }}">
                    </div>


                    {{-- Pasien (READ ONLY) --}}
                    <div class="mb-3">
                        <label class="form-label">Pasien</label>
                        <input type="text" class="form-control" value="{{ $appointment->patient->name }}" disabled>

                        <input type="hidden" name="patient_id" value="{{ $appointment->patient_id }}">
                    </div>

                    {{-- Tanggal & waktu (READ ONLY) --}}
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Tanggal</label>
                            <input type="date" class="form-control" value="{{ $appointment->appointment_date }}"
                                disabled>

                            <input type="hidden" name="appointment_date" value="{{ $appointment->appointment_date }}">
                        </div>

                        <div class="col">
                            <label class="form-label">Jam</label>
                            <input type="time" class="form-control" value="{{ $appointment->appointment_time }}"
                                disabled>

                            <input type="hidden" name="appointment_time" value="{{ $appointment->appointment_time }}">
                        </div>
                    </div>

                    {{-- STATUS (Hanya ini yang bisa diubah) --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="pending" {{ $appointment->status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="on_process" {{ $appointment->status == 'on_process' ? 'selected' : '' }}>On
                                Process</option>
                            <option value="done" {{ $appointment->status == 'done' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $appointment->status == 'cancelled' ? 'selected' : '' }}>
                                Dibatalkan</option>
                        </select>
                    </div>

                    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Update</button>

                </form>


            </div>
        </div>
    </div>
@endsection
