@extends('layouts.app')

@section('title', 'Pemeriksaan Pengajuan')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">

            <a href="{{ route('shelter.adoptions.index') }}"
               class="back-link">
                ← Kembali ke daftar pengajuan
            </a>

            <span class="eyebrow">ADOPET SHELTER REVIEW</span>

            <h1>Pemeriksaan Pengajuan</h1>

            <p>
                Periksa informasi calon adopter sebelum mengambil keputusan.
            </p>

        </div>

        <div class="pet-form-card">

            <div class="application-detail-header">

                <div>
                    <h2>{{ $application->pet->name ?? 'Hewan' }}</h2>

                    <p>
                        Calon adopter:
                        {{ $application->full_name }}
                    </p>
                </div>

                <span class="status-badge status-{{ $application->status }}">
                    {{ ucfirst($application->status) }}
                </span>

            </div>

            <hr>

            <h3>Informasi Adopter</h3>

            <div class="application-detail-grid">

                <div>
                    <label>Nama Lengkap</label>
                    <p>{{ $application->full_name }}</p>
                </div>

                <div>
                    <label>Nomor Telepon</label>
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

            <h3>Informasi Komitmen</h3>

            <div class="application-detail-block">
                <label>Alasan Adopsi</label>
                <p>{{ $application->reason }}</p>
            </div>

            <div class="application-detail-block">
                <label>Kondisi Tempat Tinggal</label>
                <p>{{ $application->housing_condition }}</p>
            </div>

            <div class="application-detail-block">
                <label>Pengalaman Merawat Hewan</label>
                <p>{{ $application->experience }}</p>
            </div>

            <div class="application-detail-block">
                <label>Komitmen</label>
                <p>{{ $application->commitment }}</p>
            </div>

            <hr>

            @if($application->status === 'pending' && in_array(auth()->user()->role, ['shelter', 'admin']))

                <h3>Keputusan Pengajuan</h3>

                @if(session('error'))
                    <div class="notice-box">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="notice-box">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form
                    action="{{ route('shelter.adoptions.review', $application) }}"
                    method="POST"
                >
                    @csrf

                    <div class="form-group">

                        <label>Catatan untuk Adopter</label>

                        <textarea
                            name="review_notes"
                            rows="5"
                            placeholder="Catatan, alasan, atau informasi tambahan untuk calon adopter..."
                        >{{ old('review_notes') }}</textarea>

                    </div>

                    <div class="review-actions">

                        <button
                            type="submit"
                            name="decision"
                            value="approved"
                            class="btn-approve"
                            onclick="return confirm('Setujui pengajuan ini? Hewan akan ditandai diadopsi.')"
                        >
                            ✓ Setujui Adopsi
                        </button>

                        <button
                            type="submit"
                            name="decision"
                            value="rejected"
                            class="btn-reject"
                            onclick="return confirm('Yakin ingin menolak pengajuan ini?')"
                        >
                            ✕ Tolak Pengajuan
                        </button>

                    </div>

                </form>

            @elseif($application->status === 'pending')

                <div class="application-detail-block">

                    <label>Status Keputusan</label>

                    <p>
                        Pengajuan ini masih menunggu keputusan dari admin atau petugas shelter.
                    </p>

                </div>

            @else

                <div class="application-detail-block">

                    <label>Catatan Keputusan</label>

                    <p>
                        {{ $application->review_notes ?: 'Tidak ada catatan.' }}
                    </p>

                </div>

                <p>
                    Pengajuan ini telah ditinjau dan tidak dapat diproses kembali.
                </p>

            @endif

        </div>

    </div>
</section>

@endsection