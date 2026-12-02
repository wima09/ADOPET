
@extends('layouts.app')

@section('title', 'Ajukan Konsultasi')

@section('content')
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

                        <input
                            type="time"
                            name="consultation_time"
                            id="consultation_time"
                            value="{{ old('consultation_time') }}"
                            required
                        >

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
@endsection
