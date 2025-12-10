@extends('layouts.app')

@section('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection

@section('content')
    <div class="container">

        <h3 class="mb-3">Tambah Appointment</h3>
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf

                    {{-- PILIH DOKTER --}}
                    <div class="mb-3">
                        <label class="form-label">Dokter</label>
                        <select name="doctor_id" id="doctor_id" class="form-select" required>
                            <option value="">-- Pilih Dokter --</option>
                            @foreach ($doctors as $d)
                                <option value="{{ $d->doctor->doctor_id }}">
                                    {{ $d->name }} ({{ $d->doctor->specialization->nama_spesialisasi ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- PILIH TANGGAL (DINAMIS) --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="text" id="appointment_date" name="appointment_date" class="form-control"
                            placeholder="Pilih tanggal" disabled required>
                    </div>


                    {{-- PILIH SLOT JAM (DINAMIS) --}}
                    <div class="mb-3">
                        <label class="form-label">Jam</label>
                        <select name="appointment_time" id="appointment_time" class="form-select" required disabled>
                            <option value="">-- Pilih Tanggal Terlebih Dahulu --</option>
                        </select>
                    </div>

                    {{-- PASIEN --}}
                    <div class="mb-3">
                        <label class="form-label">Pasien</label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">-- Pilih Pasien --</option>
                            @foreach ($patients as $p)
                                <option value="{{ $p->patient_id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>

                </form>

            </div>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    {{-- SCRIPT AJAX --}}
    <script>
        document.getElementById('doctor_id').addEventListener('change', function() {
            const doctorId = this.value;
            const dateInput = document.getElementById('appointment_date');

            if (!doctorId) {
                dateInput.disabled = true;
                dateInput.value = "";
                return;
            }

            fetch(`/appointments/get-dates/${doctorId}`)
                .then(response => response.json())
                .then(dates => {

                    dateInput.disabled = false;
                    dateInput.value = "";

                    // Destroy existing flatpickr instance (if any)
                    if (dateInput._flatpickr) {
                        dateInput._flatpickr.destroy();
                    }

                    // Initialize new datepicker with allowed dates
                    flatpickr(dateInput, {
                        dateFormat: "Y-m-d",
                        enable: dates, // hanya tanggal dokter praktek yang bisa dipilih
                    });

                })
                .catch(error => console.error(error));
        });


        document.getElementById('appointment_date').addEventListener('change', function() {
            let doctorId = document.getElementById('doctor_id').value;
            let date = this.value;


            //pilih waktu
            fetch(`/appointments/get-times/${doctorId}/${date}`)
                .then(res => res.json())
                .then(data => {
                    let select = document.getElementById('appointment_time');
                    select.disabled = false;
                    select.innerHTML = '<option value="">-- Pilih Jam --</option>';

                    data.forEach(t => {
                        select.innerHTML += `<option value="${t}">${t}</option>`;
                    });
                });
        });
    </script>
@endsection
