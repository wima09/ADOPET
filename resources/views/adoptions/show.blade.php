@extends('layouts.app')

@section('title', 'Detail Pengajuan')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">

            <a href="{{ route('adoptions.my') }}"
               class="back-link">
                ← Kembali ke pengajuan saya
            </a>

            <span class="eyebrow">ADOPET ADOPTION</span>

            <h1>Detail Pengajuan</h1>

            <p>Informasi pengajuan adopsi kamu.</p>

        </div>

        <div class="pet-form-card">

            <div class="application-detail-header">

                <div>
                    <h2>{{ $application->pet->name ?? 'Hewan' }}</h2>

                    <p>
                        {{ $application->shelter->name ?? 'Shelter' }}
                    </p>
                </div>

                <div class="status-badge status-{{ $application->status }}">
                    {{ ucfirst($application->status) }}
                </div>

            </div>

            <hr>

            <h3>Data Calon Adopter</h3>

            <div class="application-detail-grid">

                <div>
                    <label>Nama</label>
                    <p>{{ $application->full_name }}</p>
                </div>

                <div>
                    <label>Telepon</label>
                    <p>{{ $application->phone }}</p>
                </div>

                <div>
                    <label>Pekerjaan</label>
                    <p>{{ $application->occupation }}</p>
                </div>

                <div>
                    <label>Alamat</label>
                    <p>{{ $application->address }}</p>
                </div>

            </div>

            <hr>

            <h3>Komitmen Adopsi</h3>

            <div class="application-detail-block">
                <label>Alasan Adopsi</label>
                <p>{{ $application->reason }}</p>
            </div>

            <div class="application-detail-block">
                <label>Kondisi Tempat Tinggal</label>
                <p>{{ $application->housing_condition }}</p>
            </div>

            <div class="application-detail-block">
                <label>Pengalaman</label>
                <p>{{ $application->experience }}</p>
            </div>

            <div class="application-detail-block">
                <label>Komitmen</label>
                <p>{{ $application->commitment }}</p>
            </div>

            <hr>

            <h3>Informasi Keputusan Shelter</h3>

            <div class="application-detail-block">
                <label>Status</label>

                <p>
                    @switch($application->status)
                        @case('pending')
                            Pengajuan sedang menunggu pemeriksaan shelter.
                            @break

                        @case('approved')
                            Selamat! Pengajuan adopsi kamu disetujui.
                            @break

                        @case('rejected')
                            Pengajuan adopsi kamu belum disetujui.
                            @break

                        @case('cancelled')
                            Pengajuan ini dibatalkan.
                            @break
                    @endswitch
                </p>
            </div>

            @if($application->review_notes)

                <div class="application-detail-block">
                    <label>Catatan Shelter</label>

                    <p>{{ $application->review_notes }}</p>
                </div>

            @endif

            @if($application->reviewed_at)

                <div class="application-detail-block">
                    <label>Waktu Peninjauan</label>

                    <p>
                        {{ $application->reviewed_at->format('d M Y H:i') }}
                    </p>
                </div>

            @endif

        </div>

    </div>
</section>

@endsection
