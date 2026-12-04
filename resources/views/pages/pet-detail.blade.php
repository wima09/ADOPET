@extends('layouts.app')

@section('title', $pet->name . ' - ADOPET')

@section('content')

<section class="bg-cream py-10 md:py-14">
    <div class="mx-auto max-w-6xl px-5">

        <a href="{{ route('pets.index') }}"
           class="mb-6 inline-flex items-center gap-2 rounded-full border border-cream-dark bg-white px-4 py-2 text-sm font-bold text-teal transition hover:border-teal hover:bg-teal-light/40">
            ← Kembali ke Katalog
        </a>

        <div class="grid gap-8 overflow-hidden rounded-3xl border border-cream-dark bg-white p-6 shadow-sm md:grid-cols-12 md:p-8">

            {{-- Kolom Foto --}}
            <div class="md:col-span-5">
                <div class="relative overflow-hidden rounded-2xl border border-cream-dark bg-cream-light">
                    <img
                        src="{{ $pet->image
                            ? (filter_var($pet->image, FILTER_VALIDATE_URL)
                                ? $pet->image
                                : asset('storage/'.$pet->image))
                            : 'https://placehold.co/800x700?text=AdoPet' }}"
                        alt="{{ $pet->name }}"
                        class="h-80 w-full object-cover md:h-[430px]">

                    <span class="absolute left-3 top-3 rounded-full px-3.5 py-1 text-xs font-extrabold shadow-sm {{ $pet->status === 'tersedia' ? 'bg-teal text-white' : 'bg-yellow-light text-yellow-dark' }}">
                        {{ ucfirst(str_replace('_', ' ', $pet->status)) }}
                    </span>
                </div>
            </div>

            {{-- Kolom Informasi --}}
            <div class="flex flex-col justify-between space-y-6 md:col-span-7">
                <div class="space-y-4">
                    <div>
                        <span class="inline-block rounded-full bg-yellow-light px-3 py-1 text-xs font-extrabold text-yellow-dark">
                            {{ $pet->category->name ?? 'Hewan' }} · {{ $pet->breed ?: 'Campuran' }}
                        </span>

                        <h1 class="font-display mt-2 text-3xl font-bold text-teal-dark md:text-4xl">
                            {{ $pet->name }}
                        </h1>
                    </div>

                    {{-- Biaya Adopsi --}}
                    <div class="rounded-2xl border border-teal-light bg-teal-light/50 p-4">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-teal-dark">
                            Biaya Adopsi
                        </p>

                        @if ($pet->adoption_fee > 0)
                            <p class="font-display mt-1 text-2xl font-bold text-teal">
                                Rp{{ number_format($pet->adoption_fee, 0, ',', '.') }}
                            </p>
                        @else
                            <p class="font-display mt-1 text-2xl font-bold text-teal">
                                Gratis
                            </p>
                        @endif
                    </div>

                    {{-- Meta Info --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-2xl border border-cream-dark bg-cream-light p-3.5">
                            <span class="block text-xs font-semibold text-slate-500">Usia</span>
                            <strong class="mt-0.5 block text-sm font-extrabold text-slate-800">{{ $pet->age_months }} bulan</strong>
                        </div>

                        <div class="rounded-2xl border border-cream-dark bg-cream-light p-3.5">
                            <span class="block text-xs font-semibold text-slate-500">Jenis Kelamin</span>
                            <strong class="mt-0.5 block text-sm font-extrabold text-slate-800">{{ ucfirst($pet->gender) }}</strong>
                        </div>

                        <div class="rounded-2xl border border-cream-dark bg-cream-light p-3.5">
                            <span class="block text-xs font-semibold text-slate-500">Kesehatan</span>
                            <strong class="mt-0.5 block text-sm font-extrabold text-slate-800">{{ $pet->health_status }}</strong>
                        </div>

                        <div class="rounded-2xl border border-cream-dark bg-cream-light p-3.5">
                            <span class="block text-xs font-semibold text-slate-500">Shelter</span>
                            <strong class="mt-0.5 block truncate text-sm font-extrabold text-slate-800">{{ $pet->shelter->name ?? 'AdoPet' }}</strong>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="space-y-1.5 pt-1">
                        <h2 class="font-display text-lg font-bold text-teal-dark">Tentang {{ $pet->name }}</h2>
                        <p class="text-sm leading-relaxed text-slate-600">
                            {{ $pet->description ?: 'Belum ada deskripsi.' }}
                        </p>
                    </div>

                    {{-- Notice --}}
                    <div class="rounded-2xl border border-yellow-light bg-yellow-light/70 p-4 text-xs font-bold leading-relaxed text-yellow-dark sm:text-sm">
                        💚 Pastikan kamu memiliki komitmen dan kesiapan untuk merawat hewan sebelum mengajukan adopsi.
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="pt-2">
                    @if ($pet->status === 'tersedia')
                        @auth
                            @if (auth()->user()->role === 'adopter')
                                <a href="{{ route('adoptions.create', $pet) }}"
                                   class="block w-full rounded-xl bg-coral px-6 py-3.5 text-center text-sm font-bold text-white shadow-md transition hover:bg-coral-dark">
                                    Ajukan Adopsi →
                                </a>
                            @else
                                <button type="button" disabled
                                    class="w-full cursor-not-allowed rounded-xl border border-cream-dark bg-cream-light px-6 py-3.5 text-center text-sm font-bold text-slate-400">
                                    Khusus Adopter
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="block w-full rounded-xl bg-coral px-6 py-3.5 text-center text-sm font-bold text-white shadow-md transition hover:bg-coral-dark">
                                Login untuk Mengajukan Adopsi →
                            </a>
                        @endauth
                    @else
                        <button type="button" disabled
                            class="w-full cursor-not-allowed rounded-xl border border-cream-dark bg-cream-light px-6 py-3.5 text-center text-sm font-bold text-slate-400">
                            Hewan Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>

@endsection