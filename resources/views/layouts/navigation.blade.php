
@php
    $role = Auth::user()->role;

    // Format: [label, nama route, pola route yang dianggap aktif]
    $menus = match ($role) {
        'admin' => [
            ['Dashboard', 'dashboard', ['dashboard']],
            ['Kelola Hewan', 'management.pets.index', ['management.pets.*']],
            ['Kategori', 'management.categories.index', ['management.categories.*']],
            ['Pengajuan Adopsi', 'shelter.adoptions.index', ['shelter.adoptions.*']],
            ['lihat Konsultasi', 'consultations.index', ['consultations.*']],
            ['Kelola Pembayaran', 'admin.payments.index', ['admin.payments.*']],
            ['Pengaturan Pembayaran', 'admin.payment-settings.index', ['admin.payment-settings.*']],
            ['Kelola Grooming', 'admin.grooming-services.index', ['admin.grooming-services.*']],
            ['Booking Grooming', 'admin.grooming.index', ['admin.grooming.*']],
            ['Rekap Penghasilan', 'admin.reports.income', ['admin.reports.*']],
            
        ],
        'shelter' => [
            ['Dashboard', 'dashboard', ['dashboard']],
            ['Kelola Hewan', 'management.pets.index', ['management.pets.*']],
            ['Kelola Layanan Grooming', 'shelter.grooming-services.index', ['shelter.grooming-services.*']],
            ['kelola Booking Grooming', 'shelter.grooming.index', ['shelter.grooming.index']],
            ['kelola Pengajuan Adopsi', 'shelter.adoptions.index', ['shelter.adoptions.*']],
            ['Kelola Pembayaran', 'shelter.payments.index', ['shelter.payments.*']],
            ['Rekap Penghasilan', 'shelter.reports.income', ['shelter.reports.*']],
        ],
        'doctor' => [
            ['Dashboard', 'dashboard', ['dashboard']],
            ['Jadwal Praktik', 'doctor.availabilities.index', ['doctor.availabilities.*']],
            ['Konsultasi Masuk', 'consultations.index', ['consultations.*']],
        ],
        default => [
            ['Dashboard', 'dashboard', ['dashboard']],
            ['Adopsi Hewan', 'pets.index', ['pets.*']],
            ['Layanan', 'services', ['services']],
            ['Konsultasi Dokter', 'consultations.create', ['consultations.create']],
            ['Riwayat Pengajuan Adopsi', 'adoptions.index', ['adoptions.*']],
            ['Riwayat Layanan', 'consultations.my', ['consultations.my', 'grooming.my']],
            ['Riwayat Pembayaran', 'payments.history', ['payments.history']],
        ],
    };
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-[#E9EDE7] shadow-sm relative z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">

            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-2xl bg-[#2F5D3A] flex items-center justify-center text-2xl shadow-sm group-hover:bg-[#1F4128] transition">
                        🐾
                    </div>

                    <div class="leading-tight">
                        <span class="block text-xl font-extrabold tracking-wide text-[#2F5D3A]">
                            ADOPET
                        </span>
                        <span class="block text-[10px] font-semibold tracking-[0.2em] text-[#A67C52] uppercase">
                            Adopt · Love · Care
                        </span>
                    </div>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden sm:flex items-center gap-1 sm:ms-10">
                    @foreach ($menus as [$label, $routeName, $patterns])
                        <x-nav-link :href="route($routeName)" :active="request()->routeIs(...$patterns)"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            {{ $label }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            {{-- Desktop Profile Dropdown --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 px-3 py-2 rounded-xl border border-[#E9EDE7] bg-[#FAF5EC] hover:bg-[#EFF4ED] transition focus:outline-none">
                            <div class="w-9 h-9 rounded-full bg-[#2F5D3A] text-white flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>

                            <div class="text-left">
                                <p class="text-sm font-bold text-[#2F5D3A]">
                                    {{ Auth::user()->name }}
                                </p>
                                <p class="text-xs text-[#A67C52]">
                                    Akun ADOPET
                                </p>
                            </div>

                            <svg class="w-4 h-4 text-[#718075]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-[#E9EDE7]">
                            <p class="text-sm font-bold text-[#2F5D3A]">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-[#829087] mt-1">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            <span class="text-[#2F5D3A]">Profil Saya</span>
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="text-red-600">Keluar</span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Mobile Hamburger --}}
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                    class="inline-flex items-center justify-center w-11 h-11 rounded-xl text-[#2F5D3A] bg-[#EFF4ED] hover:bg-[#E3EDE1] transition focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden bg-white border-t border-[#E9EDE7]">
        <div class="px-4 pt-4 pb-3 space-y-1">
            @foreach ($menus as [$label, $routeName, $patterns])
                <x-responsive-nav-link :href="route($routeName)" :active="request()->routeIs(...$patterns)">
                    {{ $label }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        {{-- Mobile Profile --}}
        <div class="pt-4 pb-4 border-t border-[#E9EDE7] bg-[#FAF5EC]">
            <div class="px-4 flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-[#2F5D3A] text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="font-bold text-sm text-[#2F5D3A]">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="font-medium text-xs text-[#829087]">
                        {{ Auth::user()->email }}
                    </div>
                </div>
            </div>

            <div class="mt-4 px-2 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil Saya
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
