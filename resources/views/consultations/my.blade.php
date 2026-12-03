@extends('layouts.app')

@section('title', 'Riwayat Konsultasi')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
@endphp

<section class="section">
    <div class="container">

        <div class="form-page-header">
            <a href="{{ route('dashboard') }}" class="back-link">
                &larr; Kembali ke Dashboard
            </a>

            <h1>Riwayat Konsultasi</h1>
            <p>
                Pantau seluruh permintaan konsultasi kesehatan hewan
                yang telah kamu ajukan.
            </p>
        </div>

        <div class="form-actions" style="margin-bottom: 24px;">
            <a href="{{ route('consultations.create') }}" class="btn-primary">
                + Ajukan Konsultasi
            </a>
        </div>

        @if (session('success'))
            <div class="adoption-consent">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="adoption-consent">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @forelse ($consultations as $consultation)
            <div class="pet-form-card" style="margin-bottom: 24px;">

                <div class="form-page-header">
                    <h3>
                        <h3>
                            @if ($consultation->pet)
                                {{ $consultation->pet->name }}

                            @elseif ($consultation->externalPet)
                                {{ $consultation->externalPet->pet_name ?? 'Hewan tanpa nama' }}

                            @else
                                Hewan tidak tersedia
                            @endif
                        </h3>

                        @if ($consultation->pet)
                            <p>
                                Jenis Hewan:
                                {{ $consultation->pet->category->name ?? 'Kategori tidak tersedia' }}
                            </p>

                        @elseif ($consultation->externalPet)
                            <p>
                                Jenis Hewan:
                                {{ $consultation->externalPet->pet_type }}
                            </p>

                            <p>
                                Kode Hewan:
                                {{ $consultation->externalPet->pet_reference }}
                            </p>
                        @endif

                        @if ($consultation->externalPet)
                            <p>
                                Jenis Hewan:
                                {{ $consultation->externalPet->pet_type }}
                            </p>

                            <p>
                                Kode Hewan:
                                {{ $consultation->externalPet->pet_reference }}
                            </p>
                        @endif
                    </h3>

                    <p>
                        Dokter:
                        {{ $consultation->doctor->name ?? 'Dokter tidak tersedia' }}
                    </p>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal Konsultasi</label>
                        <p>
                            {{ $consultation->consultation_date->format('d-m-Y') }}
                        </p>
                    </div>

                    <div class="form-group">
                        <label>Jam Konsultasi</label>
                        <p>
                            {{ \Carbon\Carbon::parse($consultation->consultation_time)->format('H:i') }}
                        </p>
                    </div>

                    <div class="form-group form-full">
                        <label>Alasan Konsultasi</label>
                        <p>{{ $consultation->reason }}</p>
                    </div>

                    <div class="form-group form-full">
                        <label>Status Pengajuan</label>

                        <span class="status-badge status-{{ $consultation->status }}">
                            {{ $statusLabels[$consultation->status] ?? ucfirst($consultation->status) }}
                        </span>
                    </div>
                </div>

                @if (in_array($consultation->status, ['pending', 'approved'], true))
                    <form
                        action="{{ route('consultations.cancel', $consultation) }}"
                        method="POST"
                        style="margin-top: 16px;"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="btn-outline"
                            onclick="return confirm('Batalkan konsultasi ini?')"
                        >
                            Batalkan Konsultasi
                        </button>
                    </form>
                @endif

            </div>
        @empty
            <div class="pet-form-card">
                <h3>Belum Ada Konsultasi</h3>
                <p>
                    Kamu belum pernah mengajukan konsultasi.
                    Silakan ajukan konsultasi jika hewanmu membutuhkan
                    pemeriksaan atau saran dari dokter.
                </p>

                <a href="{{ route('consultations.create') }}" class="btn-primary">
                    Ajukan Konsultasi
                </a>
            </div>
        @endforelse

    </div>
</section>
@endsection