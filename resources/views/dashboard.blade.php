<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <p class="text-sm font-medium text-[#A67C52]">ADOPET MANAGEMENT</p>
                <h2 class="text-2xl font-bold text-[#2F5D3A]">
                    Dashboard
                </h2>
            </div>

            <span class="text-sm text-[#6B7C70]">
                Sistem Layanan Adopsi & Perawatan Hewan
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#FAF5EC] py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="relative overflow-hidden rounded-3xl bg-[#2F5D3A] p-7 sm:p-10 mb-8 shadow-lg">
                <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-white/5"></div>
                <div class="absolute right-28 -bottom-24 w-56 h-56 rounded-full bg-white/5"></div>

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#D5E3D4] bg-white/10 px-4 py-2 rounded-full">
                        <span>🐾</span>
                        Selamat Datang di ADOPET
                    </span>

                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-5 leading-tight">
                        Setiap Hewan Berhak
                        <span class="text-[#B8D0B5]">Mendapatkan Rumah.</span>
                    </h1>

                    <p class="text-[#E0E9DF] mt-4 leading-relaxed text-sm sm:text-base">
                        Kelola data hewan, kategori, dan pengajuan adopsi
                        dengan lebih mudah melalui satu sistem terintegrasi.
                    </p>
   
                    <div class="mt-7 flex flex-wrap gap-3">

                    @if (auth()->user()->role === 'doctor')

                        <a href="{{ route('doctor.availabilities.index') }}"
                        class="inline-flex items-center gap-2 bg-[#91A88F] text-white px-5 py-3 rounded-xl font-bold text-sm hover:bg-[#7D997B] transition">
                            Kelola Jadwal Praktik
                            <span>→</span>
                        </a>

                    @else

                        <a href="{{ route('pets.index') }}"
                        class="inline-flex items-center gap-2 bg-[#FAF5EC] text-[#2F5D3A] px-5 py-3 rounded-xl font-bold text-sm hover:bg-[#E8EEE5] transition">
                            Lihat Data Hewan
                            <span>→</span>
                        </a>

                    @endif

                    </div>
                </div>
            </div>

            {{-- Section Heading --}}
            <div class="flex items-end justify-between mb-5">
                <div>
                    <p class="text-sm font-semibold text-[#A67C52] uppercase tracking-wider">
                        Ringkasan Sistem
                    </p>
                    <h3 class="text-2xl font-bold text-[#2F5D3A] mt-1">
                        Statistik ADOPET
                    </h3>
                </div>

                <span class="hidden sm:inline-block text-sm text-[#829087]">
                    Data terkini sistem
                </span>
            </div>

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                {{-- Hewan Tersedia --}}
                <div class="bg-white rounded-2xl p-6 border border-[#E9EDE7] shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-[#EAF1E8] flex items-center justify-center text-2xl">
                            🐾
                        </div>
                        <span class="text-xs font-semibold text-[#6D8C70] bg-[#EFF5ED] px-3 py-1.5 rounded-full">
                            Data Hewan
                        </span>
                    </div>

                    <p class="text-sm font-medium text-[#7B897E] mt-6">
                        Hewan Tersedia
                    </p>

                    <div class="flex items-end gap-2 mt-1">
                        <h4 class="text-4xl font-extrabold text-[#2F5D3A]">
                            {{ $availablePets }}
                        </h4>
                        <span class="text-sm text-[#829087] mb-1">Hewan</span>
                    </div>

                    <p class="text-xs text-[#829087] mt-2">
                        {{ $adoptedPets }} sudah diadopsi · {{ $totalPets }} total hewan
                    </p>

                    <div class="h-1.5 bg-[#EDF1EA] rounded-full mt-4 overflow-hidden">
                        <div class="h-full bg-[#A67C52] rounded-full"
                             style="width: {{ $totalPets > 0 ? round($availablePets / $totalPets * 100) : 0 }}%"></div>
                    </div>
                </div>

                {{-- Total Categories --}}
                <div class="bg-white rounded-2xl p-6 border border-[#E9EDE7] shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-[#F3F0E5] flex items-center justify-center text-2xl">
                            📂
                        </div>
                        <span class="text-xs font-semibold text-[#9B8755] bg-[#F8F5EA] px-3 py-1.5 rounded-full">
                            Klasifikasi
                        </span>
                    </div>

                    <p class="text-sm font-medium text-[#7B897E] mt-6">
                        Total Kategori
                    </p>

                    <div class="flex items-end gap-2 mt-1">
                        <h4 class="text-4xl font-extrabold text-[#2F5D3A]">
                            {{ $totalCategories }}
                        </h4>
                        <span class="text-sm text-[#829087] mb-1">Kategori</span>
                    </div>

                    <p class="text-xs text-[#829087] mt-2">
                        Jenis hewan yang terdaftar
                    </p>

                    <div class="h-1.5 bg-[#EDF1EA] rounded-full mt-4 overflow-hidden">
                        <div class="h-full w-2/3 bg-[#C7B77D] rounded-full"></div>
                    </div>
                </div>

                {{-- Pengajuan Menunggu --}}
                <div class="bg-white rounded-2xl p-6 border border-[#E9EDE7] shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-[#E8F0ED] flex items-center justify-center text-2xl">
                            📋
                        </div>
                        <span class="text-xs font-semibold text-[#56816C] bg-[#EDF5F0] px-3 py-1.5 rounded-full">
                            Adopsi
                        </span>
                    </div>

                    <p class="text-sm font-medium text-[#7B897E] mt-6">
                        Pengajuan Menunggu
                    </p>

                    <div class="flex items-end gap-2 mt-1">
                        <h4 class="text-4xl font-extrabold text-[#2F5D3A]">
                            {{ $pendingApplications }}
                        </h4>
                        <span class="text-sm text-[#829087] mb-1">Pengajuan</span>
                    </div>

                    <p class="text-xs text-[#829087] mt-2">
                        {{ $approvedApplications }} disetujui · {{ $totalApplications }} total pengajuan
                    </p>

                    <div class="h-1.5 bg-[#EDF1EA] rounded-full mt-4 overflow-hidden">
                        <div class="h-full bg-[#6E9A7B] rounded-full"
                             style="width: {{ $totalApplications > 0 ? round($pendingApplications / $totalApplications * 100) : 0 }}%"></div>
                    </div>
                </div>

            </div>

            {{-- About Section --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mt-8">

                <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E9EDE7] shadow-sm p-7">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-11 h-11 rounded-xl bg-[#EAF1E8] flex items-center justify-center text-xl">
                            🌿
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-[#A67C52] uppercase tracking-wider">
                                Mengenal Kami
                            </p>
                            <h3 class="text-xl font-bold text-[#2F5D3A]">
                                Tentang ADOPET
                            </h3>
                        </div>
                    </div>

                    <p class="text-[#718075] leading-relaxed text-sm sm:text-base">
                        ADOPET merupakan sistem layanan adopsi dan perawatan
                        hewan peliharaan yang membantu shelter dalam mengelola
                        data hewan, kategori hewan, serta pengajuan adopsi
                        secara terstruktur. Kami percaya bahwa setiap hewan
                        berhak mendapatkan kasih sayang dan rumah yang layak.
                    </p>
                </div>

                <div class="bg-[#EAF1E8] rounded-2xl p-7 flex flex-col justify-between">
                    <div>
                        <span class="text-3xl">💚</span>
                        <h3 class="text-xl font-bold text-[#2F5D3A] mt-4">
                            Adopt. Love. Care.
                        </h3>
                        <p class="text-sm text-[#647B68] mt-2 leading-relaxed">
                            Berikan kesempatan kedua bagi mereka untuk
                            menemukan keluarga yang penuh kasih.
                        </p>
                    </div>

                    <a href="{{ route('pets.index') }}"
                       class="mt-6 inline-flex items-center justify-center gap-2 bg-[#2F5D3A] text-white px-5 py-3 rounded-xl font-semibold text-sm hover:bg-[#1F4128] transition">
                        Jelajahi Hewan
                        <span>→</span>
                    </a>
                </div>

            </div>

            {{-- Footer --}}
            <div class="mt-10 pt-6 border-t border-[#E5EAE2] text-center">
                <p class="text-xs text-[#89958B]">
                    © {{ date('Y') }} ADOPET. Every Pet Deserves a Loving Home.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>