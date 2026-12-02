@extends('layouts.app')

@section('title', 'Ajukan Konsultasi')

@section('content')

@php
    $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    // Ringkasan jadwal praktik per dokter, untuk ditampilkan di form
    $schedules = $doctors->mapWithKeys(function ($doctor) use ($dayNames) {
        return [
            $doctor->id => $doctor->doctorAvailabilities->map(function ($availability) use ($dayNames) {
                return $dayNames[$availability->day_of_week]
                    . ' ' . substr($availability->start_time, 0, 5)
                    . '-' . substr($availability->end_time, 0, 5);
            })->values()->all(),
        ];
    });
@endphp

<section class="section">
    <div class="container">

        <div class="form-page-header">
            <a href="{{ route('dashboard') }}" class="back-link">
                &larr; Kembali ke Dashboard
            </a>

            <h1>Ajukan Konsultasi</h1>
            <p>
                Konsultasikan kondisi dan kebutuhan kesehatan hewan
                kesayanganmu dengan dokter hewan ADOPET.
            </p>
        </div>

        <div class="pet-form-card">
            <form action="{{ route('consultations.store') }}" method="POST">
                @csrf

                <h3>Informasi Hewan</h3>

                <div class="form-grid">
                    <div class="form-group form-full">
                        <label for="pet_id">Pilih Hewan *</label>

                        <select name="pet_id" id="pet_id" required>
                            <option value="">-- Pilih Hewan --</option>

                            @foreach ($pets as $pet)
                                <option value="{{ $pet->id }}"
                                    {{ old('pet_id') == $pet->id ? 'selected' : '' }}>
                                    {{ $pet->name }}
                                    - {{ $pet->breed ?: 'Ras tidak diketahui' }}
                                </option>
                            @endforeach
                        </select>

                        @error('pet_id')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <hr>

                <h3>Informasi Dokter dan Jadwal</h3>

                <div class="form-grid">
                    <div class="form-group form-full">
                        <label for="doctor_id">Pilih Dokter *</label>

                        <select name="doctor_id" id="doctor_id" required>
                            <option value="">-- Pilih Dokter --</option>

                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}"
                                    {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                    {{ $doctor->name }}
                                </option>
                            @endforeach
                        </select>

                        <small id="doctor_schedule"></small>

                        @error('doctor_id')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="consultation_date">Tanggal Konsultasi *</label>

                        <input
                            type="date"
                            name="consultation_date"
                            id="consultation_date"
                            value="{{ old('consultation_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >

                        @error('consultation_date')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="consultation_time">Jam Konsultasi *</label>

                        <select
                            name="consultation_time"
                            id="consultation_time"
                            data-old="{{ old('consultation_time') }}"
                            disabled
                            required
                        >
                            <option value="">-- Pilih Jam --</option>
                        </select>

                        <small id="slot_hint"></small>

                        @error('consultation_time')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label for="reason">Alasan Konsultasi *</label>

                        <textarea
                            name="reason"
                            id="reason"
                            rows="5"
                            maxlength="2000"
                            placeholder="Jelaskan kondisi atau keluhan hewan..."
                            required
                        >{{ old('reason') }}</textarea>

                        @error('reason')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="adoption-consent">
                    <p>
                        Permintaan konsultasi akan dikirim kepada dokter
                        untuk ditinjau. Jadwal belum dianggap disetujui
                        sebelum mendapatkan konfirmasi.
                    </p>
                </div>

                <div class="form-actions">
                    <a href="{{ route('dashboard') }}" class="btn-outline">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Kirim Permintaan
                    </button>
                </div>

            </form>
        </div>

    </div>
</section>

<script>
    (function () {
        var doctor = document.getElementById('doctor_id');
        var date = document.getElementById('consultation_date');
        var time = document.getElementById('consultation_time');
        var hint = document.getElementById('slot_hint');
        var scheduleInfo = document.getElementById('doctor_schedule');

        var oldTime = time.dataset.old || '';
        var slotsUrl = @json(route('consultations.slots'));
        var schedules = @json($schedules);

        function showSchedule() {
            var list = schedules[doctor.value] || [];

            if (!doctor.value) {
                scheduleInfo.textContent = '';
            } else if (list.length === 0) {
                scheduleInfo.textContent = 'Dokter ini belum memiliki jadwal praktik aktif.';
            } else {
                scheduleInfo.textContent = 'Jadwal praktik: ' + list.join(', ');
            }
        }

        function resetTime() {
            time.innerHTML = '<option value="">-- Pilih Jam --</option>';
            time.disabled = true;
        }

        function loadSlots() {
            showSchedule();
            resetTime();

            if (!doctor.value || !date.value) {
                hint.textContent = 'Pilih dokter dan tanggal untuk melihat jam yang tersedia.';
                return;
            }

            hint.textContent = 'Memuat jadwal...';

            var url = slotsUrl
                + '?doctor_id=' + encodeURIComponent(doctor.value)
                + '&date=' + encodeURIComponent(date.value);

            fetch(url, { headers: { 'Accept': 'application/json' } })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Gagal memuat');
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (data.slots.length === 0) {
                        hint.textContent = 'Tidak ada jam tersedia pada tanggal tersebut. Coba tanggal lain.';
                        return;
                    }

                    data.slots.forEach(function (slot) {
                        var option = document.createElement('option');
                        option.value = slot;
                        option.textContent = slot;

                        if (slot === oldTime) {
                            option.selected = true;
                        }

                        time.appendChild(option);
                    });

                    time.disabled = false;
                    hint.textContent = data.slots.length + ' jam tersedia.';
                })
                .catch(function () {
                    hint.textContent = 'Gagal memuat jadwal. Coba lagi.';
                });
        }

        doctor.addEventListener('change', loadSlots);
        date.addEventListener('change', loadSlots);

        loadSlots();
    })();
</script>
@endsection