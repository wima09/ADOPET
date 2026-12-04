@extends('layouts.app')

@section('title', 'Adopsi Hewan - ADOPET')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden bg-gradient-to-br from-teal to-teal-dark text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-14 md:grid-cols-12 md:py-20">
        <div class="md:col-span-7">
            <span class="mb-5 inline-flex rounded-full bg-white/15 px-4 py-2 text-xs font-extrabold tracking-[0.2em] text-white backdrop-blur-sm">
                🐾 ADOPTION CENTER
            </span>

            <h1 class="font-display max-w-xl text-4xl font-bold leading-tight tracking-tight text-white md:text-6xl">
                Temukan Sahabat Baru, <span class="text-yellow">Berikan Cinta.</span>
            </h1>

            <p class="mt-6 max-w-lg text-base leading-8 text-teal-light">
                Setiap hewan memiliki cerita. Jadilah bagian dari cerita bahagia mereka dengan memberikan rumah yang penuh kasih sayang.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="#daftar-hewan"
                    class="inline-flex items-center gap-3 rounded-xl bg-coral px-7 py-4 font-bold text-white shadow-lg shadow-black/15 transition hover:-translate-y-0.5 hover:bg-coral-dark">
                    Temukan Hewan
                    <span>→</span>
                </a>
            </div>
        </div>

        <div class="relative md:col-span-5">
            <div class="relative mx-auto max-w-md">
                <div class="absolute -inset-3 rotate-3 rounded-[2rem] bg-coral/90 shadow-lg"></div>
                <div class="absolute -top-3 -right-3 z-20 flex h-12 w-12 items-center justify-center rounded-full bg-yellow text-xl font-bold text-yellow-dark shadow-md">
                    🐾
                </div>
                <img
                    src="https://images.unsplash.com/photo-1450778869180-41d0601e046e?w=1000"
                    alt="Anjing dan kucing"
                    class="relative z-10 h-[290px] w-full rounded-[2rem] object-cover shadow-xl md:h-[370px]">
                <div class="relative z-20 -mt-6 ml-2 inline-block rounded-2xl border border-cream-dark bg-cream-light p-4 shadow-xl sm:-ml-5 sm:-mt-10">
                    <p class="text-sm font-extrabold text-teal">Adopsi dengan hati ❤️</p>
                    <p class="mt-1 text-xs text-slate-600">Berikan mereka kesempatan kedua</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KATALOG --}}
<section id="daftar-hewan" class="bg-cream py-16 md:py-20">
    <div class="mx-auto max-w-7xl px-5">

        <div class="mb-10 text-center">
            <span class="text-xs font-extrabold tracking-[0.2em] text-coral">
                MEET YOUR NEW FRIEND
            </span>
            <h2 class="font-display mt-3 text-3xl font-bold text-teal-dark md:text-4xl">
                Hewan Siap Diadopsi
            </h2>
            <p class="mt-3 text-slate-600">
                Mereka sedang menunggu seseorang seperti kamu.
            </p>
        </div>

        {{-- SEARCH --}}
        <form action="{{ route('pets.index') }}" method="GET"
            class="mb-12 grid gap-3 rounded-2xl border border-cream-dark bg-white p-4 shadow-sm md:grid-cols-4 md:p-5">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau ras hewan..."
                class="w-full rounded-xl border-cream-dark bg-cream-light px-4 py-3 text-sm text-slate-800 focus:border-teal focus:ring-teal">

            <select name="category"
                class="w-full rounded-xl border-cream-dark bg-cream-light px-4 py-3 text-sm text-slate-800 focus:border-teal focus:ring-teal">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category')==$category->id)>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>

            <select name="gender"
                class="w-full rounded-xl border-cream-dark bg-cream-light px-4 py-3 text-sm text-slate-800 focus:border-teal focus:ring-teal">
                <option value="">Semua Jenis Kelamin</option>
                <option value="jantan" @selected(request('gender')==='jantan' )>Jantan</option>
                <option value="betina" @selected(request('gender')==='betina' )>Betina</option>
            </select>

            <button type="submit"
                class="rounded-xl bg-coral px-5 py-3 text-sm font-bold text-white transition hover:bg-coral-dark">
                Cari Hewan →
            </button>
        </form>

        {{-- PET LIST --}}
        <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @forelse($pets as $pet)

            <div class="group flex flex-col overflow-hidden rounded-2xl border border-cream-dark bg-white shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl">

                <div class="relative overflow-hidden bg-cream-light">
                    <img
                        src="{{ $pet->image ? (filter_var($pet->image, FILTER_VALIDATE_URL) ? $pet->image : asset('storage/'.$pet->image)) : 'https://placehold.co/600x400?text=ADOPET' }}"
                        alt="{{ $pet->name }}"
                        class="h-60 w-full object-cover transition duration-500 group-hover:scale-105">

                    <span class="absolute left-3 top-3 rounded-full bg-teal-light px-3 py-1 text-xs font-extrabold text-teal-dark shadow-sm">
                        ● Tersedia
                    </span>

                    <span class="absolute right-3 top-3 rounded-full bg-yellow-light px-3 py-1 text-xs font-extrabold text-yellow-dark shadow-sm">
                        {{ $pet->category->name ?? 'Hewan' }}
                    </span>
                </div>

                <div class="flex flex-1 flex-col justify-between p-5">
                    <div>
                        <div class="mb-1 flex items-center justify-between gap-2">
                            <h3 class="font-display text-xl font-bold text-teal-dark">
                                {{ $pet->name }}
                            </h3>
                            <span class="text-xs font-bold text-coral">
                                {{ $pet->shelter->name ?? 'Shelter' }}
                            </span>
                        </div>

                        <p class="text-sm text-slate-500">
                            {{ $pet->breed ?: 'Ras campuran' }}
                        </p>

                        <div class="mt-3 rounded-xl bg-cream-light px-3.5 py-2.5">
                            @if ($pet->adoption_fee > 0)
                            <span class="text-lg font-extrabold text-teal">
                                Rp{{ number_format($pet->adoption_fee, 0, ',', '.') }}
                            </span>
                            @else
                            <span class="text-lg font-extrabold text-teal">
                                Gratis
                            </span>
                            @endif

                            <p class="text-[11px] font-semibold text-slate-500">Biaya adopsi</p>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-lg bg-yellow-light px-3 py-1.5 text-xs font-bold text-yellow-dark">
                                ♡ {{ $pet->age_months }} bulan
                            </span>
                            <span class="rounded-lg bg-teal-light px-3 py-1.5 text-xs font-bold text-teal-dark">
                                {{ ucfirst($pet->gender) }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 space-y-2">
                        <a href="{{ route('pets.show', $pet) }}"
                            class="block rounded-xl border border-teal py-2.5 text-center text-sm font-bold text-teal transition hover:bg-teal-light/60">
                            Lihat Detail →
                        </a>

                        @auth
                        @if(auth()->user()->role === 'adopter' && $pet->status === 'tersedia')
                        <a href="{{ route('adoptions.create', $pet) }}"
                            class="block rounded-xl bg-coral py-2.5 text-center text-sm font-bold text-white transition hover:bg-coral-dark">
                            Ajukan Adopsi
                        </a>
                        @endif
                        @else
                        @if($pet->status === 'tersedia')
                        <a href="{{ route('login') }}"
                            class="block rounded-xl bg-coral py-2.5 text-center text-sm font-bold text-white transition hover:bg-coral-dark">
                            Login untuk Adopsi
                        </a>
                        @endif
                        @endauth
                    </div>
                </div>
            </div>

            @empty
            <div class="col-span-full rounded-2xl border border-dashed border-cream-dark bg-white px-6 py-16 text-center">
                <div class="text-5xl">🐾</div>
                <h3 class="font-display mt-4 text-xl font-bold text-teal-dark">
                    Hewan tidak ditemukan
                </h3>
                <p class="mt-2 text-sm text-slate-500">
                    Coba gunakan kata kunci pencarian lainnya.
                </p>
                <a href="{{ route('pets.index') }}"
                    class="mt-5 inline-block rounded-xl bg-coral px-6 py-3 text-sm font-bold text-white transition hover:bg-coral-dark">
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


@endsection