
@extends('layouts.app')

@section('title', 'ADOPET - Temukan Sahabat Terbaikmu')

@section('content')

<div class="min-h-screen bg-[#FAF5EC] text-[#26352d]">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 border-b border-[#e8ece5] bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">

            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#2F5D3A] text-xl text-white">
                    🐾
                </div>
                <span class="text-2xl font-extrabold tracking-tight text-[#2F5D3A]">
                    ADO<span class="text-[#A67C52]">PET.</span>
                </span>
            </a>

            <div class="hidden items-center gap-8 text-sm font-semibold text-stone-600 md:flex">
                <a href="{{ route('home') }}" class="text-[#2F5D3A]">Beranda</a>
                <a href="{{ route('pets.index') }}" class="hover:text-[#2F5D3A]">Adopsi</a>
                <a href="#tentang" class="hover:text-[#2F5D3A]">Tentang Kami</a>
                <a href="#proses" class="hover:text-[#2F5D3A]">Cara Adopsi</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl bg-[#2F5D3A] px-5 py-3 text-sm font-bold text-white hover:bg-[#1F4128]">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden rounded-xl px-4 py-3 text-sm font-bold text-[#2F5D3A] hover:bg-[#f0f3ed] sm:inline-block">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-[#2F5D3A] px-5 py-3 text-sm font-bold text-white hover:bg-[#1F4128]">
                        Daftar
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    {{-- HERO --}}
    <section class="overflow-hidden">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:px-8 lg:py-28">

            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-[#e9f0e7] px-4 py-2 text-sm font-bold text-[#42664b]">
                    🐾 Sahabat baru, cerita baru
                </span>

                <h1 class="mt-7 text-4xl font-extrabold leading-tight tracking-tight text-[#2F5D3A] sm:text-5xl lg:text-6xl">
                    Temukan Sahabat
                    <span class="text-[#A67C52]">Terbaikmu</span>
                    Hari Ini.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-8 text-stone-500 sm:text-lg">
                    Setiap hewan memiliki cerita dan menunggu keluarga
                    yang tepat. Temukan teman terbaikmu dan berikan
                    mereka rumah penuh kasih sayang bersama ADOPET.
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="{{ route('pets.index') }}"
                       class="rounded-xl bg-[#2F5D3A] px-7 py-4 font-bold text-white shadow-lg shadow-[#2F5D3A]/20 transition hover:-translate-y-1 hover:bg-[#1F4128]">
                        Temukan Hewan →
                    </a>

                    <a href="#tentang"
                       class="rounded-xl border border-[#dce5da] bg-white px-7 py-4 font-bold text-[#2F5D3A] transition hover:bg-[#edf3ed]">
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="mt-12 flex flex-wrap gap-8">
                    <div>
                        <p class="text-3xl font-extrabold text-[#2F5D3A]">
                            {{ $pets->count() }}+
                        </p>
                        <p class="mt-1 text-sm text-stone-500">Hewan tersedia</p>
                    </div>

                    <div>
                        <p class="text-3xl font-extrabold text-[#2F5D3A]">
                            {{ $categories->count() }}+
                        </p>
                        <p class="mt-1 text-sm text-stone-500">Kategori hewan</p>
                    </div>

                    <div>
                        <p class="text-3xl font-extrabold text-[#2F5D3A]">100%</p>
                        <p class="mt-1 text-sm text-stone-500">Penuh kasih sayang</p>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-[#dce9d9] blur-2xl"></div>

                <div class="relative overflow-hidden rounded-[2rem] bg-[#e7ede2] p-3 shadow-2xl shadow-[#2F5D3A]/10">
                    <img
                        src="https://images.unsplash.com/photo-1543466835-00a7907e9de1?auto=format&fit=crop&w=1000&q=85"
                        alt="Anjing sahabat ADOPET"
                        class="h-[420px] w-full rounded-[1.5rem] object-cover sm:h-[520px]"
                    >

                    <div class="absolute bottom-8 left-8 right-8 rounded-2xl bg-white/95 p-5 shadow-xl backdrop-blur">
                        <p class="text-sm font-semibold text-[#A67C52]">MULAI PERJALANANMU</p>
                        <p class="mt-1 text-xl font-extrabold text-[#2F5D3A]">
                            Satu adopsi, satu kehidupan baru.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- KATEGORI --}}
    <section class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="text-center">
                <p class="text-sm font-bold uppercase tracking-[.2em] text-[#A67C52]">
                    Jelajahi kategori
                </p>
                <h2 class="mt-3 text-3xl font-extrabold text-[#2F5D3A] sm:text-4xl">
                    Temukan Teman Favoritmu
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-stone-500">
                    Pilih kategori hewan yang ingin kamu jadikan bagian dari keluarga.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-4">
                @forelse($categories as $category)
                    <a href="{{ route('pets.index', ['category' => $category->id]) }}"
                       class="group rounded-2xl border border-[#e9eee7] bg-[#fafbf8] p-7 text-center transition hover:-translate-y-1 hover:border-[#A67C52] hover:bg-[#edf3ed]">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#e5eee2] text-3xl">
                            🐾
                        </div>

                        <h3 class="mt-4 font-extrabold text-[#2F5D3A]">
                            {{ $category->name }}
                        </h3>

                        <p class="mt-1 text-sm text-stone-500">
                            {{ $category->pets_count }} hewan
                        </p>
                    </a>
                @empty
                    <p class="col-span-full text-center text-stone-500">
                        Belum ada kategori hewan.
                    </p>
                @endforelse
            </div>

        </div>
    </section>

    {{-- HEWAN TERSEDIA --}}
    <section class="py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[.2em] text-[#A67C52]">
                        Sahabat menunggumu
                    </p>
                    <h2 class="mt-3 text-3xl font-extrabold text-[#2F5D3A] sm:text-4xl">
                        Hewan Siap Diadopsi
                    </h2>
                    <p class="mt-3 text-stone-500">
                        Kenali beberapa sahabat yang sedang mencari rumah baru.
                    </p>
                </div>

                <a href="{{ route('pets.index') }}"
                   class="font-bold text-[#2F5D3A] hover:text-[#A67C52]">
                    Lihat Semua Hewan →
                </a>
            </div>

            <div class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($pets as $pet)
                    <div class="group overflow-hidden rounded-3xl border border-[#e9eee7] bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-xl">

                        <div class="relative h-64 overflow-hidden bg-[#edf3ed]">
                            @if($pet->image)
                                <img src="{{ asset('storage/' . $pet->image) }}"
                                     alt="{{ $pet->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center text-7xl">
                                    🐾
                                </div>
                            @endif

                            <span class="absolute left-4 top-4 rounded-full bg-white px-4 py-2 text-xs font-bold text-[#2F5D3A] shadow">
                                {{ $pet->category->name ?? 'Hewan' }}
                            </span>
                        </div>

                        <div class="p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-xl font-extrabold text-[#2F5D3A]">
                                        {{ $pet->name }}
                                    </h3>
                                    <p class="mt-1 text-sm text-stone-500">
                                        {{ $pet->breed ?? 'Ras tidak diketahui' }}
                                    </p>
                                </div>

                                <span class="rounded-full bg-[#edf3ed] px-3 py-1 text-xs font-bold text-[#42664b]">
                                    Tersedia
                                </span>
                            </div>

                            <div class="mt-5 flex flex-wrap gap-4 text-sm text-stone-500">
                                <span>⚥ {{ ucfirst($pet->gender ?? '-') }}</span>
                                <span>♥ {{ $pet->age_months ?? '-' }} bulan</span>
                            </div>

                            <div class="mt-5 border-t border-stone-100 pt-5">
                                <p class="mb-4 text-sm text-stone-500">
                                    Shelter: {{ $pet->shelter->name ?? 'ADOPET Shelter' }}
                                </p>

                                <a href="{{ route('pets.show', $pet) }}"
                                   class="block rounded-xl bg-[#2F5D3A] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#1F4128]">
                                    Lihat Detail Hewan →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full rounded-3xl bg-white p-12 text-center">
                        <div class="text-5xl">🐾</div>
                        <h3 class="mt-4 text-xl font-bold text-[#2F5D3A]">
                            Belum Ada Hewan Tersedia
                        </h3>
                        <p class="mt-2 text-stone-500">
                            Silakan kunjungi kembali nanti.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    {{-- TENTANG --}}
    <section id="tentang" class="bg-[#2F5D3A] py-20 text-white">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 lg:grid-cols-2 lg:px-8">

            <div>
                <p class="text-sm font-bold uppercase tracking-[.2em] text-[#b7cdb4]">
                    Tentang ADOPET
                </p>

                <h2 class="mt-4 text-3xl font-extrabold leading-tight sm:text-4xl">
                    Karena Setiap Hewan Berhak Mendapatkan Rumah.
                </h2>

                <p class="mt-6 leading-8 text-white/70">
                    ADOPET hadir sebagai platform yang menghubungkan calon
                    adopter dengan shelter untuk membantu proses adopsi
                    hewan menjadi lebih mudah, aman, dan terorganisir.
                </p>

                <a href="{{ route('pets.index') }}"
                   class="mt-8 inline-flex rounded-xl bg-white px-7 py-4 font-bold text-[#2F5D3A] transition hover:bg-[#e9f0e7]">
                    Mulai Adopsi →
                </a>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-3xl bg-white/10 p-7">
                    <div class="text-4xl">🏡</div>
                    <h3 class="mt-5 text-lg font-bold">Rumah Baru</h3>
                    <p class="mt-2 text-sm leading-6 text-white/60">
                        Membantu hewan menemukan keluarga yang tepat.
                    </p>
                </div>

                <div class="mt-10 rounded-3xl bg-white/10 p-7">
                    <div class="text-4xl">❤️</div>
                    <h3 class="mt-5 text-lg font-bold">Penuh Kasih</h3>
                    <p class="mt-2 text-sm leading-6 text-white/60">
                        Mengutamakan kesejahteraan setiap hewan.
                    </p>
                </div>

                <div class="rounded-3xl bg-white/10 p-7">
                    <div class="text-4xl">🤝</div>
                    <h3 class="mt-5 text-lg font-bold">Terpercaya</h3>
                    <p class="mt-2 text-sm leading-6 text-white/60">
                        Menghubungkan adopter dan shelter.
                    </p>
                </div>

                <div class="mt-10 rounded-3xl bg-white/10 p-7">
                    <div class="text-4xl">🐶</div>
                    <h3 class="mt-5 text-lg font-bold">Sahabat Baru</h3>
                    <p class="mt-2 text-sm leading-6 text-white/60">
                        Awal perjalanan bersama keluarga baru.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- CARA ADOPSI --}}
    <section id="proses" class="bg-white py-20">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="text-center">
                <p class="text-sm font-bold uppercase tracking-[.2em] text-[#A67C52]">
                    Proses sederhana
                </p>
                <h2 class="mt-3 text-3xl font-extrabold text-[#2F5D3A] sm:text-4xl">
                    Bagaimana Cara Mengadopsi?
                </h2>
            </div>

            <div class="mt-14 grid gap-8 md:grid-cols-3">
                <div class="rounded-3xl bg-[#fafbf8] p-8 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#e5eee2] text-3xl">🔎</div>
                    <p class="mt-5 text-sm font-bold text-[#A67C52]">LANGKAH 01</p>
                    <h3 class="mt-2 text-xl font-extrabold text-[#2F5D3A]">Pilih Hewan</h3>
                    <p class="mt-3 leading-7 text-stone-500">Temukan hewan yang sesuai dengan keinginanmu.</p>
                </div>

                <div class="rounded-3xl bg-[#fafbf8] p-8 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#e5eee2] text-3xl">📝</div>
                    <p class="mt-5 text-sm font-bold text-[#A67C52]">LANGKAH 02</p>
                    <h3 class="mt-2 text-xl font-extrabold text-[#2F5D3A]">Ajukan Adopsi</h3>
                    <p class="mt-3 leading-7 text-stone-500">Isi formulir pengajuan adopsi dengan lengkap.</p>
                </div>

                <div class="rounded-3xl bg-[#fafbf8] p-8 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#e5eee2] text-3xl">🏡</div>
                    <p class="mt-5 text-sm font-bold text-[#A67C52]">LANGKAH 03</p>
                    <h3 class="mt-2 text-xl font-extrabold text-[#2F5D3A]">Sambut Sahabat</h3>
                    <p class="mt-3 leading-7 text-stone-500">Tunggu persetujuan dan sambut anggota keluarga baru.</p>
                </div>
            </div>

        </div>
    </section>

    {{-- CTA --}}
    <section class="px-6 py-20">
        <div class="mx-auto max-w-7xl rounded-[2rem] bg-[#e9f0e7] px-8 py-14 text-center sm:px-16">
            <h2 class="text-3xl font-extrabold text-[#2F5D3A] sm:text-4xl">
                Siap Menemukan Sahabat Baru?
            </h2>

            <p class="mx-auto mt-4 max-w-xl leading-7 text-stone-600">
                Jangan biarkan mereka menunggu lebih lama.
                Mulai perjalanan adopsimu bersama ADOPET sekarang.
            </p>

            <a href="{{ route('pets.index') }}"
               class="mt-8 inline-flex rounded-xl bg-[#2F5D3A] px-8 py-4 font-bold text-white transition hover:bg-[#1F4128]">
                Temukan Sahabatku →
            </a>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-[#1F4128] px-6 py-12 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-3">

            <div>
                <h2 class="text-2xl font-extrabold">ADO<span class="text-[#A67C52]">PET.</span></h2>
                <p class="mt-4 max-w-sm text-sm leading-7 text-white/60">
                    Platform layanan adopsi dan perawatan hewan peliharaan.
                    Bersama menciptakan kehidupan yang lebih baik bagi setiap hewan.
                </p>
            </div>

            <div>
                <h3 class="font-bold">Navigasi</h3>
                <div class="mt-4 flex flex-col gap-3 text-sm text-white/60">
                    <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                    <a href="{{ route('pets.index') }}" class="hover:text-white">Adopsi Hewan</a>
                    <a href="#tentang" class="hover:text-white">Tentang Kami</a>
                    <a href="#proses" class="hover:text-white">Cara Adopsi</a>
                </div>
            </div>

            <div>
                <h3 class="font-bold">Mulai Bersama Kami</h3>
                <div class="mt-4 flex flex-col gap-3 text-sm text-white/60">
                    <a href="{{ route('login') }}" class="hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-white">Register</a>
                    <a href="{{ route('pets.index') }}" class="hover:text-white">Jelajahi Hewan</a>
                </div>
            </div>

        </div>

        <div class="mx-auto mt-12 max-w-7xl border-t border-white/10 pt-6 text-center text-sm text-white/50">
            © {{ date('Y') }} ADOPET. Semua hak dilindungi.
        </div>
    </footer>

</div>

@endsection
