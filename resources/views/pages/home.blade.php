@extends('layouts.app')

@section('title', 'Beranda - ADOPET')

@section('content')
<div class="space-y-16 md:space-y-20">

    {{-- HERO --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-teal to-teal-dark p-8 text-white shadow-lg md:p-12">
            <div class="grid items-center gap-10 lg:grid-cols-12">

                <div class="space-y-5 lg:col-span-7">
                    <span class="inline-flex rounded-full bg-white/15 px-4 py-1.5 text-xs font-extrabold tracking-[0.18em] text-white backdrop-blur-sm">
                        🐾 WELCOME TO ADOPET
                    </span>

                    <h1 class="font-display text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">
                        Berikan Mereka <br>
                        <span class="text-yellow">Rumah Penuh Cinta.</span>
                    </h1>

                    <p class="max-w-xl text-base leading-relaxed text-teal-light sm:text-lg">
                        Temukan sahabat terbaikmu melalui layanan adopsi dan perawatan hewan peliharaan AdoPet. Karena setiap hewan pantas mendapatkan kasih sayang.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#tentang"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-white/80 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                            Tentang Kami
                        </a>

                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-coral px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-coral-dark">
                            Bergabung Sekarang →
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-3 pt-4 sm:gap-4">
                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm">
                            <div class="font-display text-2xl font-bold text-yellow sm:text-3xl">150+</div>
                            <p class="mt-0.5 text-xs font-semibold text-teal-light sm:text-sm">Hewan Diadopsi</p>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm">
                            <div class="font-display text-2xl font-bold text-yellow sm:text-3xl">50+</div>
                            <p class="mt-0.5 text-xs font-semibold text-teal-light sm:text-sm">Hewan Tersedia</p>
                        </div>

                        <div class="rounded-2xl bg-white/10 p-4 backdrop-blur-sm">
                            <div class="font-display text-2xl font-bold text-yellow sm:text-3xl">100+</div>
                            <p class="mt-0.5 text-xs font-semibold text-teal-light sm:text-sm">Keluarga Bahagia</p>
                        </div>
                    </div>
                </div>

                <div class="relative lg:col-span-5">
                    <div class="relative mx-auto max-w-md">
                        <div class="absolute -inset-3 rotate-3 rounded-[2rem] bg-coral/90 shadow-lg"></div>
                        <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=1000"
                             alt="Anjing peliharaan"
                             class="relative z-10 h-72 w-full rounded-[2rem] object-cover shadow-xl sm:h-96">

                        <div class="relative z-20 -mt-6 ml-2 flex items-center gap-3 rounded-2xl border border-cream-dark bg-cream-light p-4 text-slate-800 shadow-xl sm:-ml-5 sm:-mt-10">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-light text-xl">💚</span>
                            <div>
                                <strong class="block text-sm font-extrabold text-teal-dark">Adopsi, Jangan Membeli</strong>
                                <p class="text-xs text-slate-600">Berikan kesempatan hidup baru.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- TENTANG KAMI --}}
    <section id="tentang" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-cream-dark bg-white p-6 shadow-sm md:p-10">
            <div class="mb-8 text-center">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-coral">ABOUT US</span>
                <h2 class="font-display mt-2 text-3xl font-bold text-teal-dark md:text-4xl">Mengenal AdoPet</h2>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Bersama menciptakan kehidupan lebih baik bagi hewan.</p>
            </div>

            <div class="grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <img class="h-72 w-full rounded-2xl border border-cream-dark object-cover shadow-sm sm:h-80"
                         src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=1000"
                         alt="Hewan peliharaan">
                </div>

                <div class="space-y-4 lg:col-span-7">
                    <span class="inline-block rounded-full bg-yellow-light px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-yellow-dark">
                        OUR STORY
                    </span>

                    <h3 class="font-display text-2xl font-bold leading-snug text-teal-dark sm:text-3xl">
                        Setiap Hewan Berhak Mendapatkan Kasih Sayang.
                    </h3>

                    <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                        AdoPet adalah sistem layanan adopsi dan perawatan hewan peliharaan yang menghubungkan calon adopter, shelter, dan tenaga profesional perawatan hewan.
                    </p>

                    <p class="text-sm leading-relaxed text-slate-600 sm:text-base">
                        Kami ingin mempermudah masyarakat menemukan sahabat baru sekaligus memastikan hewan mendapatkan perawatan yang layak.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ADOPTION CENTER --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-coral">ADOPTION CENTER</span>
                <h2 class="font-display mt-2 text-3xl font-bold text-teal-dark md:text-4xl">Temukan Sahabat Baru</h2>
                <p class="mt-1 text-sm text-slate-600 sm:text-base">Hewan-hewan lucu sedang menunggu keluarga baru.</p>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($pets as $pet)
                <div class="group flex flex-col overflow-hidden rounded-2xl border border-cream-dark bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-lg">
                    <div class="relative overflow-hidden bg-cream-light">
                        <img src="{{ $pet->image
                                ? (filter_var($pet->image, FILTER_VALIDATE_URL)
                                    ? $pet->image
                                    : asset('storage/'.$pet->image))
                                : 'https://placehold.co/600x400?text=AdoPet' }}"
                             alt="{{ $pet->name }}"
                             class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">

                        <span class="absolute left-3 top-3 rounded-full bg-teal-light px-3 py-1 text-xs font-extrabold text-teal-dark">
                            ● Tersedia
                        </span>
                    </div>

                    <div class="flex flex-1 flex-col justify-between p-5 space-y-4">
                        <div class="space-y-2">
                            <h3 class="font-display text-xl font-bold text-teal-dark">{{ $pet->name }}</h3>

                            <p class="text-xs font-semibold text-slate-500">
                                {{ $pet->breed ?: 'Campuran' }} · {{ $pet->category->name ?? 'Hewan' }}
                            </p>

                            <div class="flex flex-wrap gap-2 pt-1">
                                <span class="rounded-lg bg-yellow-light px-2.5 py-1 text-xs font-bold text-yellow-dark">
                                    {{ $pet->age_months }} bulan
                                </span>
                                <span class="rounded-lg bg-cream-light px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    {{ $pet->shelter->name ?? 'AdoPet Shelter' }}
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('pet.detail', $pet) }}"
                           class="block w-full rounded-xl bg-coral py-2.5 text-center text-sm font-bold text-white transition hover:bg-coral-dark">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-cream-dark bg-white px-6 py-12 text-center">
                    <h3 class="font-display text-lg font-bold text-teal-dark">Belum ada hewan tersedia</h3>
                    <p class="mt-1 text-sm text-slate-500">Silakan kunjungi kembali nanti.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- OUR SERVICES --}}
    <section class="mx-auto max-w-7xl px-4 pb-8 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-cream-dark bg-cream-light p-6 shadow-sm md:p-10">
            <div class="mb-8 text-center">
                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-coral">OUR SERVICES</span>
                <h2 class="font-display mt-2 text-3xl font-bold text-teal-dark md:text-4xl">Perawatan Terbaik untuk Hewanmu</h2>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Jaga kesehatan dan kebahagiaan sahabat kesayanganmu.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-cream-dark bg-white p-5 text-center shadow-sm transition hover:-translate-y-1">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-light text-2xl">✂️</div>
                    <h3 class="font-display text-lg font-bold text-teal-dark">Grooming</h3>
                    <p class="mt-1 text-xs text-slate-600 sm:text-sm">Perawatan bulu dan kebersihan hewan.</p>
                </div>

                <div class="rounded-2xl border border-cream-dark bg-white p-5 text-center shadow-sm transition hover:-translate-y-1">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-coral-light text-2xl">💉</div>
                    <h3 class="font-display text-lg font-bold text-teal-dark">Vaksinasi</h3>
                    <p class="mt-1 text-xs text-slate-600 sm:text-sm">Menjaga kesehatan melalui vaksinasi.</p>
                </div>

                <div class="rounded-2xl border border-cream-dark bg-white p-5 text-center shadow-sm transition hover:-translate-y-1">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-light text-2xl">🩺</div>
                    <h3 class="font-display text-lg font-bold text-teal-dark">Konsultasi</h3>
                    <p class="mt-1 text-xs text-slate-600 sm:text-sm">Konsultasi dengan dokter hewan.</p>
                </div>

                <div class="rounded-2xl border border-cream-dark bg-white p-5 text-center shadow-sm transition hover:-translate-y-1">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-light text-2xl">🐾</div>
                    <h3 class="font-display text-lg font-bold text-teal-dark">Pemeriksaan</h3>
                    <p class="mt-1 text-xs text-slate-600 sm:text-sm">Pemeriksaan kesehatan secara berkala.</p>
                </div>
            </div>

            <div class="mt-8 text-center">
                <a href="{{ route('services') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-coral px-7 py-3.5 text-sm font-bold text-white shadow-md transition hover:bg-coral-dark">
                    Semua Layanan →
                </a>
            </div>
        </div>
    </section>

</div>
@endsection