@php
    $role = Auth::user()->role ?? 'adopter';
    $roleLabel = match ($role) {
        'admin' => 'Administrator',
        'shelter' => 'Petugas Shelter',
        'doctor' => 'Dokter Hewan',
        default => 'Akun ADOPET',
    };
@endphp

<nav x-data="{ open: false }" class="bg-cream-light/95 backdrop-blur-md border-b border-cream-dark sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center gap-6">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/adopet-logo.png') }}"
                            alt="ADOPET"
                            class="h-11 w-auto object-contain"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <span class="hidden font-display font-bold text-2xl text-teal tracking-tight items-center gap-1.5">
                            ADOPET
                        </span>
                    </a>
                </div>

                <!-- Navigation Links Berdasarkan Role -->
                <div class="hidden lg:flex lg:items-center lg:space-x-1.5">
                    <!-- Dashboard (Semua Role) -->
                    <a href="{{ route('dashboard') }}"
                       class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('dashboard') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                        <span>🏠</span> Dashboard
                    </a>

                    @if($role === 'admin')
                        <a href="{{ route('management.pets.index') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('management.pets.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>🐾</span> Data Hewan
                        </a>
                        <a href="{{ route('management.categories.index') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('management.categories.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>📂</span> Kategori
                        </a>
                        
                        <a href="{{ route('admin.grooming-services.index') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('grooming-services.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>✂️</span> Layanan Grooming
                        </a>

                        <!-- Dropdown Pemantauan, Keuangan & Pengaturan Admin -->
                        <div class="relative" x-data="{ adminMore: false }">
                            <button @click="adminMore = !adminMore" @click.away="adminMore = false"
                                    class="px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:bg-teal-light hover:text-teal-dark transition-all duration-200 flex items-center gap-1">
                                <span>⚙️</span> Lainnya
                                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': adminMore}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="adminMore" x-transition
                                class="absolute left-0 mt-2 w-60 rounded-2xl shadow-lg bg-white border border-cream-dark py-2 z-50"
                                style="display: none;">

                                <!-- Pemantauan Semua Layanan -->
                                <div class="px-4 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Pemantauan Layanan
                                </div>

                                <a href="{{ route('shelter.adoptions.index') }}"
                                class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                    🐾 Pantau Pengajuan Adopsi
                                </a>

                                <a href="{{ route('admin.grooming.index') }}"
                                class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                    ✂️ Pantau Booking Grooming
                                </a>

                                <a href="{{ route('consultations.index') }}"
                                class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                    🩺 Pantau Konsultasi
                                </a>

                                <div class="border-t border-cream-dark my-2"></div>

                                <!-- Keuangan & Pengaturan -->
                                <div class="px-4 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">
                                    Keuangan & Pengaturan
                                </div>

                                @if(Route::has('admin.reports.income'))
                                    <a href="{{ route('admin.reports.income') }}"
                                    class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                        Rekap Penghasilan
                                    </a>
                                @endif

                                @if(Route::has('admin.payment-settings.index'))
                                    <a href="{{ route('admin.payment-settings.index') }}"
                                    class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                        Pengaturan Pembayaran
                                    </a>
                                @endif
                            </div>
                        </div>
  

                    @elseif($role === 'shelter')
                        <a href="{{ route('management.pets.index') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('management.pets.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>🐾</span> Hewan Shelter
                        </a>
                        <a href="{{ route('shelter.adoptions.index') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('shelter.adoptions.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>📋</span> Pengajuan Masuk
                        </a>
                        @if(Route::has('shelter.grooming.index'))
                            <a href="{{ route('shelter.grooming.index') }}"
                            class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('shelter.grooming.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                                <span>✂️</span> Permintaan Grooming
                            </a>
                        @endif
                        @if(Route::has('shelter.reports.income'))
                            <a href="{{ route('shelter.reports.income') }}"
                            class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('shelter.reports.income') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                                <span>💰</span> Rekap Penghasilan
                            </a>
                        @endif

                    @elseif($role === 'doctor')
                        <a href="{{ route('doctor.availabilities.index') }}"
                            class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('doctor.availabilities.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>🗓️</span> Jadwal Praktik
                        </a>

                        @if(Route::has('consultations.index'))
                            <a href="{{ route('consultations.index') }}"
                                class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('consultations.index') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                                <span>🩺</span> Permintaan Konsultasi
                            </a>
                        @endif

                    @else
                        <!-- Role: Adopter -->
                        <a href="{{ route('pets.index') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('pets.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>🐕</span> Adopsi
                        </a>

                        @if(Route::has('grooming.create'))
                            <a href="{{ route('grooming.create') }}"
                            class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('grooming.create') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                                <span>✂️</span> Layanan
                            </a>
                        @endif

                        <a href="{{ route('consultations.create') }}"
                           class="px-4 py-2 rounded-full text-sm font-bold transition-all duration-200 flex items-center gap-1.5 {{ request()->routeIs('consultations.*') ? 'bg-teal text-white shadow-sm' : 'text-slate-700 hover:bg-teal-light hover:text-teal-dark' }}">
                            <span>🩺</span> Konsultasi Dokter
                        </a>

                        <!-- Dropdown Riwayat -->
                        <div class="relative" x-data="{ historyOpen: false }">
                            <button @click="historyOpen = !historyOpen" @click.away="historyOpen = false"
                                    class="px-4 py-2 rounded-full text-sm font-bold text-slate-700 hover:bg-teal-light hover:text-teal-dark transition-all duration-200 flex items-center gap-1">
                                <span>📋</span> Riwayat
                                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': historyOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="historyOpen" x-transition
                                 class="absolute left-0 mt-2 w-56 rounded-2xl shadow-lg bg-white border border-cream-dark py-2 z-50" style="display: none;">
                                <a href="{{ route('adoptions.my') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                    Riwayat Pengajuan Adopsi
                                </a>
                                <a href="{{ route('grooming.my') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream">
                                    Riwayat Layanan
                                </a>
                                <a href="{{ route('consultations.my') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                    Riwayat Konsultasi
                                </a>
                                @if(Route::has('payments.history'))
                                    <a href="{{ route('payments.history') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-cream hover:text-teal">
                                        Riwayat Pembayaran
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Profil Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 px-3.5 py-2 rounded-full bg-white border border-cream-dark hover:border-coral transition duration-150">
                            <div class="w-8 h-8 rounded-full bg-teal text-white flex items-center justify-center font-bold text-sm">
                                {{ substr(Auth::user()?->name, 0, 1) }}
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-extrabold text-slate-800 leading-tight">{{ Auth::user()?->name }}</div>
                                <div class="text-[11px] font-bold text-coral leading-tight">{{ $roleLabel }}</div>
                            </div>
                            <svg class="fill-current h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Saya') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();" class="text-coral-dark">
                                {{ __('Keluar') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>