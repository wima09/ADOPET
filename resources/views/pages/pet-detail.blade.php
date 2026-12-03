
@extends('layouts.app')

@section('title', $pet->name)

@section('content')

<section class="section">
    <div class="container">

        <a href="{{ route('adoption') }}" class="back-link">
            ← Kembali ke Katalog
        </a>

        <div class="detail-grid">

            <div class="detail-image">
                <img
                    src="{{ $pet->image
                        ? (filter_var($pet->image, FILTER_VALIDATE_URL)
                            ? $pet->image
                            : asset('storage/'.$pet->image))
                        : 'https://placehold.co/800x700?text=AdoPet' }}"
                    alt="{{ $pet->name }}">
            </div>

            <div class="detail-info">

                <span class="pet-badge detail-badge">
                    {{ ucfirst(str_replace('_', ' ', $pet->status)) }}
                </span>

                <h1>{{ $pet->name }}</h1>

                <p>
                    {{ $pet->breed ?: 'Campuran' }}
                    ·
                    {{ $pet->category->name ?? 'Hewan' }}
                </p>

                <div class="mt-5 rounded-2xl border border-[#e5eadf] bg-[#f5f8f1] p-5">
                    <p class="text-sm font-semibold text-stone-500">
                        Biaya Adopsi
                    </p>

                    @if ($pet->adoption_fee > 0)
                        <p class="mt-1 text-2xl font-extrabold text-[#2F5D3A]">
                            Rp{{ number_format($pet->adoption_fee, 0, ',', '.') }}
                        </p>
                    @else
                        <p class="mt-1 text-2xl font-extrabold text-[#2F5D3A]">
                            Gratis
                        </p>
                    @endif
                </div>


                <div class="detail-meta">
                    <div>
                        <span>Usia</span>
                        <strong>{{ $pet->age_months }} bulan</strong>
                    </div>

                    <div>
                        <span>Jenis Kelamin</span>
                        <strong>{{ ucfirst($pet->gender) }}</strong>
                    </div>

                    <div>
                        <span>Kesehatan</span>
                        <strong>{{ $pet->health_status }}</strong>
                    </div>

                    <div>
                        <span>Shelter</span>
                        <strong>{{ $pet->shelter->name ?? 'AdoPet' }}</strong>
                    </div>
                </div>

                <h3>Tentang {{ $pet->name }}</h3>

                <p>{{ $pet->description ?: 'Belum ada deskripsi.' }}</p>

                <div class="notice-box">
                    💚 Pastikan kamu memiliki komitmen
                    dan kesiapan untuk merawat hewan sebelum
                    mengajukan adopsi.
                </div>

                @if ($pet->status === 'tersedia')
                    @auth
                        @if (auth()->user()->role === 'adopter')
                            <a href="{{ route('adoptions.create', $pet) }}"
                            class="btn-primary full-button">
                                Ajukan Adopsi →
                            </a>
                        @else
                            <button class="btn-outline full-button" disabled>
                                Khusus Adopter
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary full-button">
                            Login untuk Mengajukan Adopsi →
                        </a>
                    @endauth
                @else
                    <button class="btn-outline full-button" disabled>
                        Hewan Tidak Tersedia
                    </button>
                @endif

            </div>

        </div>

    </div>
</section>

@endsection
