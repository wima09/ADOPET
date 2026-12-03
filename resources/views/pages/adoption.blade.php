
@extends('layouts.app')

@section('title', 'Adopsi Hewan - ADOPET')

@section('content')

{{-- NAVBAR --}}
<nav class="sticky top-0 z-50 border-b border-[#e9eee8] bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
        <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-tight text-[#2F5D3A]">
            ADOPET<span class="text-[#d49a59]">.</span>
        </a>

        <div class="hidden items-center gap-8 text-sm font-semibold text-stone-600 md:flex">
            <a href="{{ url('/') }}" class="hover:text-[#2F5D3A]">Beranda</a>
            <a href="{{ route('pets.index') }}" class="text-[#2F5D3A]">Adopsi</a>
            @auth
                <a href="{{ url('/dashboard') }}" class="hover:text-[#2F5D3A]">Dashboard</a>
            @endauth
        </div>

        <div class="flex items-center gap-3">
            @auth
                <span class="hidden text-sm font-semibold text-stone-600 sm:inline">
                    Halo, {{ auth()->user()->name }}
                </span>
            @else
                <a href="{{ route('login') }}"
                class="rounded-xl border border-[#2F5D3A] px-4 py-2.5 text-sm font-bold text-[#2F5D3A] hover:bg-[#edf3ed]">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="relative overflow-hidden bg-[#edf2e9]">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 md:grid-cols-2 md:py-24">
        <div>
            <span class="mb-5 inline-flex rounded-full bg-white px-4 py-2 text-xs font-extrabold tracking-[0.2em] text-[#54745b]">
                ADOPTION CENTER
            </span>

            <h1 class="max-w-xl text-4xl font-extrabold leading-tight tracking-tight text-[#203c2c] md:text-6xl">
                Temukan Sahabat Baru, <span class="text-[#c18a4b]">Berikan Cinta.</span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-8 text-[#66766a]">
                Setiap hewan memiliki cerita. Jadilah bagian dari cerita bahagia mereka dengan memberikan rumah yang penuh kasih sayang.
            </p>

            <a href="#daftar-hewan"
               class="mt-8 inline-flex items-center gap-3 rounded-xl bg-[#2F5D3A] px-7 py-4 font-bold text-white shadow-lg shadow-[#2F5D3A]/15 hover:-translate-y-1 hover:bg-[#1F4128]">
                Temukan Hewan
                <span>→</span>
            </a>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 rounded-[2rem] bg-[#dce6d8] rotate-3"></div>
            <img
                src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=1000"
                alt="Anjing dan kucing"
                class="relative h-[300px] w-full rounded-[2rem] object-cover shadow-xl md:h-[420px]"
            >
            <div class="absolute -bottom-5 -left-4 rounded-2xl bg-white p-4 shadow-xl md:left-[-25px]">
                <p class="text-sm font-bold text-[#2F5D3A]">Adopsi dengan hati ❤️</p>
                <p class="mt-1 text-xs text-stone-500">Berikan mereka kesempatan kedua</p>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG --}}
<section id="daftar-hewan" class="bg-[#FAF5EC] py-16 md:py-20">
    <div class="mx-auto max-w-7xl px-5">

        <div class="mb-10 text-center">
            <span class="text-xs font-extrabold tracking-[0.2em] text-[#a47b4c]">
                MEET YOUR NEW FRIEND
            </span>
            <h2 class="mt-3 text-3xl font-extrabold text-[#203c2c] md:text-4xl">
                Hewan Siap Diadopsi
            </h2>
            <p class="mt-3 text-stone-500">
                Mereka sedang menunggu seseorang seperti kamu.
            </p>
        </div>

        {{-- SEARCH --}}
        <form action="{{ route('pets.index') }}" method="GET"
              class="mb-12 grid gap-3 rounded-2xl border border-[#e9eee8] bg-white p-4 shadow-sm md:grid-cols-4 md:p-5">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau ras hewan..."
                class="w-full rounded-xl border-stone-200 bg-[#fafbf9] px-4 py-3 text-sm focus:border-[#54745b] focus:ring-[#54745b]"
            >

            <select name="category"
                class="w-full rounded-xl border-stone-200 bg-[#fafbf9] px-4 py-3 text-sm focus:border-[#54745b] focus:ring-[#54745b]">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="gender"
                class="w-full rounded-xl border-stone-200 bg-[#fafbf9] px-4 py-3 text-sm focus:border-[#54745b] focus:ring-[#54745b]">
                <option value="">Semua Jenis Kelamin</option>
                <option value="jantan" @selected(request('gender') === 'jantan')>Jantan</option>
                <option value="betina" @selected(request('gender') === 'betina')>Betina</option>
            </select>

            <button type="submit"
                class="rounded-xl bg-[#2F5D3A] px-5 py-3 text-sm font-bold text-white hover:bg-[#1F4128]">
                Cari Hewan →
            </button>
        </form>

        {{-- PET LIST --}}
        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @forelse($pets as $pet)

                <div class="group overflow-hidden rounded-2xl border border-[#e9eee8] bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                    <div class="relative overflow-hidden">
                        <img
                            src="{{ $pet->image ? (filter_var($pet->image, FILTER_VALIDATE_URL) ? $pet->image : asset('storage/'.$pet->image)) : 'https://placehold.co/600x400?text=ADOPET' }}"
                            alt="{{ $pet->name }}"
                            class="h-60 w-full object-cover transition duration-500 group-hover:scale-105"
                        >

                        <span class="absolute left-4 top-4 rounded-full bg-[#e8f2e8] px-3 py-1.5 text-xs font-bold text-[#356344]">
                            ● Tersedia
                        </span>
                    </div>

                    <div class="p-5">
                        <div class="mb-2 flex items-center justify-between gap-2">
                            <h3 class="text-xl font-extrabold text-[#203c2c]">
                                {{ $pet->name }}
                            </h3>
                            <span class="text-xs font-semibold text-[#9b825e]">
                                {{ $pet->category->name ?? 'Hewan' }}
                            </span>
                        </div>

                        <p class="text-sm text-stone-500">
                            {{ $pet->breed ?: 'Ras campuran' }}
                        </p>

                        <div class="mt-3">
                            @if ($pet->adoption_fee > 0)
                                <span class="text-lg font-extrabold text-[#2F5D3A]">
                                    Rp{{ number_format($pet->adoption_fee, 0, ',', '.') }}
                                </span>
                            @else
                                <span class="text-lg font-extrabold text-[#2F5D3A]">
                                    Gratis
                                </span>
                            @endif

                            <p class="text-xs text-stone-400">Biaya adopsi</p>
                        </div>

                        <div class="mt-5 flex gap-2">
                            <span class="rounded-lg bg-[#f4f5f0] px-3 py-2 text-xs font-semibold text-stone-600">
                                ♡ {{ $pet->age_months }} bulan
                            </span>
                            <span class="rounded-lg bg-[#f4f5f0] px-3 py-2 text-xs font-semibold text-stone-600">
                                {{ ucfirst($pet->gender) }}
                            </span>
                        </div>

                        <a href="{{ route('pets.show', $pet) }}"
                           class="mt-5 block rounded-xl border border-[#2F5D3A] py-3 text-center text-sm font-bold text-[#2F5D3A] hover:bg-[#edf3ed]">
                            Lihat Detail →
                        </a>

                        @auth
                            @if(auth()->user()->role === 'adopter' && $pet->status === 'tersedia')
                                <a href="{{ route('adoptions.create', $pet) }}"
                                   class="mt-2 block rounded-xl bg-[#2F5D3A] py-3 text-center text-sm font-bold text-white hover:bg-[#1F4128]">
                                    Ajukan Adopsi
                                </a>
                            @endif
                        @else
                            @if($pet->status === 'tersedia')
                                <a href="{{ route('login') }}"
                                   class="mt-2 block rounded-xl bg-[#2F5D3A] py-3 text-center text-sm font-bold text-white hover:bg-[#1F4128]">
                                    Login untuk Adopsi
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-16 text-center">
                    <div class="text-5xl">🐾</div>
                    <h3 class="mt-4 text-xl font-extrabold text-[#203c2c]">
                        Hewan tidak ditemukan
                    </h3>
                    <p class="mt-2 text-sm text-stone-500">
                        Coba gunakan kata kunci pencarian lainnya.
                    </p>
                    <a href="{{ route('pets.index') }}"
                       class="mt-5 inline-block rounded-xl bg-[#2F5D3A] px-6 py-3 text-sm font-bold text-white">
                        Reset Filter
                    </a>
                </div>
            @endforelse

        </div>

        <div class="mt-12">
            {{ $pets->links() }}
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="bg-[#203c2c] py-10 text-white">
    <div class="mx-auto flex max-w-7xl flex-col justify-between gap-5 px-5 md:flex-row md:items-center">
        <div>
            <h2 class="text-2xl font-extrabold">ADOPET<span class="text-[#d49a59]">.</span></h2>
            <p class="mt-2 text-sm text-white/60">
                Temukan sahabat, bagikan kebahagiaan.
            </p>
        </div>

        <p class="text-sm text-white/50">
            © {{ date('Y') }} ADOPET. All rights reserved.
        </p>
    </div>
</footer>

@endsection
