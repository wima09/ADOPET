<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- 1. HERO BANNER -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-teal to-teal-dark p-8 md:p-11 shadow-lg">
            <div class="absolute -right-14 -top-14 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>
            <div class="absolute right-24 -bottom-16 w-48 h-48 rounded-full bg-yellow/15 pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 text-white text-xs font-bold">
                        🐾 {{ $hero['badge'] ?? 'Selamat Datang di ADOPET' }}
                    </span>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                        {{ $hero['title'] ?? 'Setiap Hewan Berhak' }} <br>
                        <span class="text-yellow">{{ $hero['highlight'] ?? 'Mendapatkan Rumah.' }}</span>
                    </h1>

                    <p class="text-teal-light text-base sm:text-lg max-w-xl leading-relaxed">
                        {{ $hero['text'] ?? 'Temukan hewan yang cocok denganmu, ajukan adopsi, dan pantau statusnya di sini.' }}
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        <a href="{{ $hero['button_url'] ?? route('pets.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-coral hover:bg-coral-dark text-white font-bold text-sm shadow-md transition-all duration-200">
                            {{ $hero['button_label'] ?? 'Jelajahi Katalog Hewan' }} <span>🐾</span>
                        </a>
                        <a href="{{ route('consultations.my') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-transparent hover:bg-white/10 text-white border-2 border-white/75 font-bold text-sm transition-all duration-200">
                            Booking Konsultasi
                        </a>
                    </div>
                </div>

                <!-- Ilustrasi Kanan -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-72 h-60 flex items-center justify-center">
                        <div class="absolute inset-2 bg-coral rounded-[42%_58%_70%_30%/45%_45%_55%_55%] rotate-6 shadow-md"></div>
                        <div class="absolute -top-2 right-6 w-11 h-11 rounded-full bg-yellow text-teal-dark flex items-center justify-center text-xl font-bold shadow">
                            🐾
                        </div>
                        <div class="relative z-10 flex items-center gap-3 text-6xl drop-shadow">
                            <span>🐕</span>
                            <span>🐈</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. KARTU STATISTIK (UNTUK ADMIN / SHELTER / DOCTOR) -->
        @if(!empty($cards))
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($cards as $card)
                    <div class="bg-white rounded-3xl p-5 border border-cream-dark shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="w-10 h-10 rounded-2xl bg-teal-light text-teal-dark flex items-center justify-center text-lg">
                                {{ $card['icon'] }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-yellow-light text-yellow-dark text-xs font-bold">
                                {{ $card['tag'] }}
                            </span>
                        </div>
                        <div class="text-xs font-bold text-slate-500">{{ $card['label'] }}</div>
                        <div class="mt-1 flex items-baseline gap-2">
                            <span class="font-display text-3xl font-bold text-slate-800">{{ $card['value'] }}</span>
                            <span class="text-xs font-semibold text-slate-500">{{ $card['unit'] }}</span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">{{ $card['note'] }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- 3. SECTIONS (PENGAJUAN ADOPSI SAYA & KONSULTASI SAYA) -->
        @if(!empty($sections))
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($sections as $section)
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-cream-dark shadow-sm flex flex-col justify-between space-y-5">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-9 h-9 rounded-2xl {{ $loop->first ? 'bg-coral-light text-coral' : 'bg-teal-light text-teal-dark' }} flex items-center justify-center text-base font-bold">
                                        {{ $loop->first ? '🐾' : '💚' }}
                                    </span>
                                    <h2 class="font-display text-xl font-bold text-slate-800">{{ $section['title'] }}</h2>
                                </div>

                                @if(!empty($section['link']))
                                    <a href="{{ $section['link']['url'] }}"
                                       class="text-sm font-bold {{ $loop->first ? 'text-coral hover:text-coral-dark' : 'text-teal hover:text-teal-dark' }} transition">
                                        {{ $section['link']['label'] }} →
                                    </a>
                                @endif
                            </div>

                            @if(!empty($section['counts']))
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="rounded-2xl bg-yellow-light p-4 text-center">
                                        <div class="font-display text-2xl font-bold text-yellow-dark">{{ $section['counts']['pending'] ?? 0 }}</div>
                                        <div class="text-xs font-bold text-yellow-dark mt-0.5">Menunggu</div>
                                    </div>
                                    <div class="rounded-2xl bg-teal-light p-4 text-center">
                                        <div class="font-display text-2xl font-bold text-teal">{{ $section['counts']['approved'] ?? 0 }}</div>
                                        <div class="text-xs font-bold text-teal-dark mt-0.5">Disetujui</div>
                                    </div>
                                    <div class="rounded-2xl bg-coral-light p-4 text-center">
                                        <div class="font-display text-2xl font-bold text-coral">{{ $section['counts']['rejected'] ?? 0 }}</div>
                                        <div class="text-xs font-bold text-coral-dark mt-0.5">Ditolak</div>
                                    </div>
                                </div>
                            @endif

                            @if(!empty($section['items']))
                                <div class="divide-y divide-cream-dark">
                                    @foreach($section['items'] as $item)
                                        <div class="py-3 flex items-center justify-between gap-3">
                                            <div>
                                                <div class="text-sm font-bold text-slate-800">{{ $item['title'] }}</div>
                                                <div class="text-xs text-slate-500">{{ $item['subtitle'] }} · {{ $item['date'] }}</div>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-light text-yellow-dark capitalize">
                                                {{ $item['status'] }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-slate-500 text-center py-2">
                                    {{ $section['empty'] ?? 'Belum ada data.' }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- 4. PILAR NILAI (ADOPT. LOVE. CARE.) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl p-4 border border-cream-dark flex items-center gap-4">
                <span class="w-12 h-12 rounded-2xl bg-teal-light text-teal flex items-center justify-center text-2xl shrink-0">🐾</span>
                <div>
                    <div class="font-display font-bold text-teal text-lg">Adopt.</div>
                    <p class="text-xs text-slate-600">Beri rumah baru penuh kehangatan bagi hewan terlantar.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-cream-dark flex items-center gap-4">
                <span class="w-12 h-12 rounded-2xl bg-coral-light text-coral flex items-center justify-center text-2xl shrink-0">❤️</span>
                <div>
                    <div class="font-display font-bold text-coral text-lg">Love.</div>
                    <p class="text-xs text-slate-600">Bangun ikatan kasih sayang bersama sahabat berbulu.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-cream-dark flex items-center gap-4">
                <span class="w-12 h-12 rounded-2xl bg-yellow-light text-yellow-dark flex items-center justify-center text-2xl shrink-0">✨</span>
                <div>
                    <div class="font-display font-bold text-yellow-dark text-lg">Care.</div>
                    <p class="text-xs text-slate-600">Pantau kesehatan hewan bersama dokter & shelter tepercaya.</p>
                </div>
            </div>
        </div>

        <!-- 5. TENTANG ADOPET & MENUNGGU RUMAH BARU -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-cream-dark shadow-sm flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-coral">
                        <span class="w-7 h-7 rounded-lg bg-teal-light text-teal flex items-center justify-center">🌿</span>
                        Mengenal Kami
                    </div>
                    <h3 class="font-display text-2xl font-bold text-teal">Tentang ADOPET</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        ADOPET merupakan sistem layanan adopsi dan perawatan hewan peliharaan yang membantu shelter serta pecinta hewan terhubung secara aman dan penuh kasih sayang.
                    </p>
                </div>
                <a href="{{ route('pets.index') }}"
                   class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-2xl bg-coral hover:bg-coral-dark text-white font-bold text-sm transition">
                    Lihat Katalog Hewan
                </a>
            </div>

            <div class="lg:col-span-8 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-display text-xl font-bold text-slate-800">Menunggu Rumah Baru 🏡</h3>
                    <a href="{{ route('pets.index') }}" class="text-sm font-bold text-teal hover:underline">Lihat Semua →</a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @forelse($featuredPets as $pet)
                        <div class="bg-white rounded-2xl overflow-hidden border border-cream-dark shadow-sm hover:-translate-y-0.5 transition flex flex-col">
                            <div class="relative h-36 bg-cream-light">
                                @if(!empty($pet->photo))
                                    <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-4xl">🐾</div>
                                @endif
                                <span class="absolute top-2 left-2 px-2.5 py-0.5 rounded-full bg-yellow text-yellow-dark text-[11px] font-bold">
                                    {{ $pet->category->name ?? 'Tersedia' }}
                                </span>
                            </div>
                            <div class="p-3 flex-1 flex flex-col justify-between space-y-2">
                                <div>
                                    <div class="font-bold text-slate-800 text-sm truncate">{{ $pet->name }}</div>
                                    <div class="text-xs text-slate-500 truncate">{{ $pet->shelter->name ?? 'Shelter ADOPET' }}</div>
                                </div>
                                <a href="{{ route('pets.index') }}"
                                   class="block w-full text-center py-1.5 rounded-xl bg-coral hover:bg-coral-dark text-white text-xs font-bold transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 sm:col-span-4 bg-white rounded-2xl p-6 border border-cream-dark text-center text-sm text-slate-500">
                            Belum ada hewan berstatus tersedia saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>