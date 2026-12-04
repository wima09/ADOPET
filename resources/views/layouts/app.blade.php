<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'ADOPET'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-cream text-slate-800 selection:bg-coral selection:text-white">
        <div class="min-h-screen flex flex-col relative overflow-x-hidden">
            <div class="fixed inset-0 pointer-events-none opacity-[0.04] z-0"
                 style="background-image: radial-gradient(#008088 1.5px, transparent 1.5px); background-size: 32px 32px;">
            </div>

            <div class="relative z-10 flex-1 flex flex-col">
                @include('layouts.navigation')

                @isset($header)
                    <header class="bg-cream-light/80 border-b border-cream-dark">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main class="flex-1 py-8">
                    @hasSection('content')
                        @yield('content')
                    @else
                        {{ $slot ?? '' }}
                    @endif
                </main>

                {{-- FOOTER UTAMA (SATU-SATUNYA FOOTER) --}}
                <footer class="mt-16 bg-gradient-to-br from-teal-dark to-[#004A50] text-white border-t-4 border-yellow">
                    <div class="mx-auto max-w-7xl px-6 py-12 lg:px-8">
                        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12">

                            {{-- Kolom 1: Brand & Sosial Media --}}
                            <div class="space-y-4 lg:col-span-5">
                                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                                    <img src="{{ asset('images/adopet-logo.png') }}"
                                         alt="ADOPET"
                                         class="h-10 w-auto object-contain rounded-lg bg-white/95 p-1"
                                         onerror="this.style.display='none'">
                                    <span class="font-display text-2xl font-bold tracking-tight text-white">
                                        ADOPET<span class="text-yellow">.</span>
                                    </span>
                                </a>

                                <p class="max-w-sm text-sm leading-relaxed text-teal-light/90">
                                    Sistem layanan adopsi dan perawatan hewan peliharaan yang menghubungkan adopter, shelter, dan dokter hewan dengan penuh kasih sayang.
                                </p>

                                {{-- Link Sosial Media --}}
                                <div class="pt-1 flex flex-wrap gap-2.5">
                                    <a href="https://instagram.com/adopet" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-coral">
                                        <span>📸</span> instagram.com/adopet
                                    </a>
                                    <a href="https://facebook.com/adopet" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-coral">
                                        <span>📘</span> facebook.com/adopet
                                    </a>
                                    <a href="https://tiktok.com/@adopet" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-coral">
                                        <span>🎵</span> tiktok.com/@adopet
                                    </a>
                                </div>
                            </div>

                            {{-- Kolom 2: Navigasi --}}
                            <div class="space-y-3 lg:col-span-3">
                                <h3 class="font-display text-base font-bold uppercase tracking-wider text-yellow">
                                    Navigasi
                                </h3>
                                <ul class="space-y-2.5 text-sm font-semibold text-teal-light">
                                    <li>
                                        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 transition hover:text-yellow">
                                            <span class="text-coral">•</span> Beranda
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('pets.index') }}" class="inline-flex items-center gap-2 transition hover:text-yellow">
                                            <span class="text-coral">•</span> Adopsi Hewan
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ Route::has('services') ? route('services') : url('/services') }}" class="inline-flex items-center gap-2 transition hover:text-yellow">
                                            <span class="text-coral">•</span> Layanan
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/#tentang') }}" class="inline-flex items-center gap-2 transition hover:text-yellow">
                                            <span class="text-coral">•</span> Tentang Kami
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            {{-- Kolom 3: Kontak Person --}}
                            <div class="space-y-3 lg:col-span-4">
                                <h3 class="font-display text-base font-bold uppercase tracking-wider text-yellow">
                                    Hubungi Kami
                                </h3>
                                <ul class="space-y-3 text-sm text-teal-light">
                                    <li class="flex items-start gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-yellow">📍</span>
                                        <span class="pt-1 font-medium">Surabaya, Indonesia</span>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-coral">✉️</span>
                                        <a href="mailto:hello@AdoPet.id" class="pt-1 font-medium transition hover:text-yellow">
                                            hello@AdoPet.id
                                        </a>
                                    </li>
                                    <li class="flex items-start gap-3">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-teal-light">📞</span>
                                        <a href="tel:+6281200000000" class="pt-1 font-medium transition hover:text-yellow">
                                            +62 812 0000 0000
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </div>

                        {{-- Garis Pemisah & Copyright --}}
                        <div class="mt-10 border-t border-white/15 pt-6 flex flex-col items-center justify-between gap-2 text-center sm:flex-row">
                            <p class="text-xs font-bold tracking-wide text-teal-light/90">
                                © 2026 ADOPET. <span class="text-yellow">Adopt.Love.Care</span>
                            </p>
                            <p class="text-xs text-teal-light/70">
                                Every Pet Deserves a Loving Home 🐾
                            </p>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </body>
</html>