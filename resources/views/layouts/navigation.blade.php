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

                    {{-- Menu Dokter --}}
                    @if (Auth::user()->role === 'doctor')

                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('doctor.availabilities.index')" :active="request()->routeIs('doctor.availabilities.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Jadwal Praktik
                        </x-nav-link>

                    {{-- Menu Shelter --}}
                    @elseif (Auth::user()->role === 'shelter')

                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('pets.index')" :active="request()->routeIs('pets.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Kelola Hewan
                        </x-nav-link>

                        <x-nav-link :href="route('management.categories.index')" :active="request()->routeIs('management.categories.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Kategori
                        </x-nav-link>

                        <x-nav-link :href="route('shelter.adoptions.index')" :active="request()->routeIs('shelter.adoptions.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Pengajuan Adopsi
                        </x-nav-link>

                    {{-- Menu Adopter --}}
                    @else

                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('pets.index')" :active="request()->routeIs('pets.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Hewan
                        </x-nav-link>

                        <x-nav-link :href="route('management.categories.index')" :active="request()->routeIs('management.categories.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Kategori
                        </x-nav-link>

                        <x-nav-link :href="route('adoptions.index')" :active="request()->routeIs('adoptions.*')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Pengajuan Adopsi
                        </x-nav-link>
                        <x-nav-link :href="route('consultations.create')" :active="request()->routeIs('consultations.create', 'consultations.store')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Konsultasi Dokter
                        </x-nav-link>

                        <x-nav-link :href="route('consultations.my')" :active="request()->routeIs('consultations.my')"
                            class="!border-0 !rounded-xl !px-4 !py-2.5 !text-sm !font-semibold">
                            Riwayat Konsultasi
                        </x-nav-link>

                    @endif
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

            {{-- Menu Dokter --}}
            @if (Auth::user()->role === 'doctor')

                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('doctor.availabilities.index')" :active="request()->routeIs('doctor.availabilities.*')">
                    Jadwal Praktik
                </x-responsive-nav-link>

            {{-- Menu Shelter --}}
            @elseif (Auth::user()->role === 'shelter')

                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('pets.index')" :active="request()->routeIs('pets.*')">
                    Kelola Hewan
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('management.categories.index')" :active="request()->routeIs('management.categories.*')">
                    Kategori
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('shelter.adoptions.index')" :active="request()->routeIs('shelter.adoptions.*')">
                    Pengajuan Adopsi
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('consultations.create')" :active="request()->routeIs('consultations.create', 'consultations.store')">
                    Konsultasi Dokter
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('consultations.my')" :active="request()->routeIs('consultations.my')">
                    Riwayat Konsultasi
                </x-responsive-nav-link>

            {{-- Menu Adopter --}}
            @else

                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('pets.index')" :active="request()->routeIs('pets.*')">
                    Hewan
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('management.categories.index')" :active="request()->routeIs('management.categories.*')">
                    Kategori
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('adoptions.index')" :active="request()->routeIs('adoptions.*')">
                    Pengajuan Adopsi
                </x-responsive-nav-link>

            @endif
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
