@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Appointments</h3>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Tambah Appointment</a>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th>Pasien</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>No. Antrian</th>
                            <th>Status</th>
                            <th width="140px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($appointments as $ap)
                            <tr>
                                <td>{{ $ap->doctor->user->name ?? '-' }}</td>
                                <td>{{ $ap->patient->name ?? '-' }}</td>

                                <td>{{ \Carbon\Carbon::parse($ap->appointment_date)->format('d-M-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($ap->appointment_time)->format('H:i')}}</td>

                                <td>
                                    <span class="badge bg-primary">{{ $ap->queue_number }}</span>
                                </td>

                                <td>
                                    @php
                                        $colors = [
                                            'pending' => 'secondary',
                                            'on_process' => 'info',
                                            'done' => 'success',
                                            'cancelled' => 'danger',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $colors[$ap->status] ?? 'secondary' }}">
                                        {{ ucfirst(str_replace('_', ' ', $ap->status)) }}
                                    </span>
                                </td>

                                <td width="170px">

                                    {{-- IF STATUS MASIH PENDING → BOLEH EDIT & HAPUS --}}
                                    @if ($ap->status === 'pending')
                                        {{-- BUTTON EDIT --}}
                                        {{-- <a href="{{ route('appointments.edit', $ap->appointment_id) }}"
                                            class="btn btn-sm btn-warning w-50 mb-1">
                                            Edit
                                        </a> --}}

                                        <button class="btn btn-danger btn-sm mb-1" data-bs-toggle="modal"
                                            data-bs-target="#cancelModal" data-id="{{ $ap->appointment_id }}"
                                            data-patient="{{ $ap->patient->name ?? '-' }}"
                                            data-date="{{ $ap->appointment_date }}"
                                            data-doctor="{{ $ap->doctor->user->name ?? '-' }}">
                                            Batalkan
                                        </button>


                                        {{-- BUTTON DELETE --}}
                                        {{-- <form action="{{ route('appointments.destroy', $ap->appointment_id) }}"
                                            method="POST" onsubmit="return confirm('Hapus appointment ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger w-50">
                                                Hapus
                                            </button>
                                        </form> --}}
                                    @else
                                        {{-- JIKA BUKAN PENDING, Aksi Hilang --}}
                                        <span class="text-muted">Tidak ada aksi</span>
                                    @endif

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada appointment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                {{ $appointments->links() }}
            </div>
        </div>

    </div>
    @include('appointments.cancel-modal')
@endsection

@section('scripts')
    <script>
        const cancelModal = document.getElementById('cancelModal');

        cancelModal.addEventListener('show.bs.modal', function(event) {
            let button = event.relatedTarget;

            let id = button.getAttribute('data-id');
            let patient = button.getAttribute('data-patient');
            let doctor = button.getAttribute('data-doctor');
            let date = button.getAttribute('data-date');

            // Isi modal
            document.getElementById('cancelPatient').innerText = patient;
            document.getElementById('cancelDoctor').innerText = doctor;
            document.getElementById('cancelDate').innerText = date;

            // Set route pengiriman
            document.getElementById('cancelForm').action = "/appointments/" + id + "/cancel";
        });
    </script>
@endsection
