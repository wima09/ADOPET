
@extends('layouts.app')

@section('title', 'Layanan ADOPET')

@section('content')

@php
    $services = [
        [
            'name' => 'Grooming',
            'subtitle' => 'Perawatan dan kebersihan',
            'description' => 'Rawat kebersihan dan kesehatan bulu hewan kesayangan melalui layanan mandi, potong bulu, dan perawatan tubuh.',
            'icon' => '✂️',
            'color' => 'coral',
            'features' => ['Mandi dan membersihkan bulu', 'Perawatan kuku', 'Membersihkan telinga'],
        ],
        [
            'name' => 'Vaksinasi',
            'subtitle' => 'Perlindungan kesehatan',
            'description' => 'Bantu menjaga kesehatan hewan kesayangan dengan mendapatkan informasi dan konsultasi mengenai vaksinasi.',
            'icon' => '💉',
            'color' => 'yellow',
            'features' => ['Informasi vaksinasi', 'Konsultasi kebutuhan vaksin', 'Pemantauan kesehatan'],
        ],
        [
            'name' => 'Konsultasi',
            'subtitle' => 'Konsultasi dokter hewan',
            'description' => 'Konsultasikan pertanyaan dan keluhan kesehatan hewan kesayangan bersama dokter hewan.',
            'icon' => '🩺',
            'color' => 'teal',
            'features' => ['Konsultasi kesehatan', 'Diskusi keluhan hewan', 'Saran perawatan'],
        ],
        [
            'name' => 'Pemeriksaan',
            'subtitle' => 'Pemeriksaan kesehatan',
            'description' => 'Dapatkan informasi dan konsultasi mengenai pemeriksaan kesehatan rutin untuk menjaga kondisi hewan.',
            'icon' => '🐾',
            'color' => 'purple',
            'features' => ['Informasi pemeriksaan', 'Konsultasi kondisi hewan', 'Pemantauan kesehatan'],
        ],
    ];
@endphp

<section class="relative overflow-hidden bg-[#F8F0E0]">
    <div class="absolute -top-20 -right-20 w-72 h-72 bg-[#F8B018]/15 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 -left-20 w-72 h-72 bg-[#008088]/10 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-14">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-[#008088] text-xs font-extrabold tracking-widest shadow-sm">
                <span>🐾</span>
                ADOPET SERVICES
            </span>

            <h1 class="mt-6 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-800 leading-tight">
                Perawatan Terbaik untuk
                <span class="text-[#008088]">Sahabat Kesayangan</span>
            </h1>

            <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Temukan berbagai layanan perawatan dan kesehatan hewan
                untuk membantu sahabat berbulu tetap sehat, bersih, dan bahagia.
            </p>

            <div class="mt-7 flex justify-center gap-3 flex-wrap">
                <span class="px-4 py-2 rounded-full bg-white text-slate-600 text-sm font-semibold shadow-sm">
                    ✨ Perawatan
                </span>
                <span class="px-4 py-2 rounded-full bg-white text-slate-600 text-sm font-semibold shadow-sm">
                    🩺 Kesehatan
                </span>
                <span class="px-4 py-2 rounded-full bg-white text-slate-600 text-sm font-semibold shadow-sm">
                    ❤️ Kasih Sayang
                </span>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#FFFDF8] py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-extrabold tracking-widest text-[#F85048] uppercase">
                    Pilihan Layanan
                </span>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-800">
                    Jelajahi Layanan Kami
                </h2>
                <p class="mt-2 text-slate-500">
                    Pilih layanan yang sesuai dengan kebutuhan hewan kesayanganmu.
                </p>
            </div>

            <div class="text-sm font-semibold text-[#008088]">
                {{ count($services) }} Layanan Tersedia
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            @foreach($services as $service)

                @php
                    $bookingUrl = route('login');

                    if (Auth::check() && Auth::user()->role === 'adopter') {
                        $bookingUrl = $service['name'] === 'Grooming'
                            ? route('grooming.create')
                            : route('consultations.create');
                    }
                @endphp

                <div class="group flex flex-col bg-white rounded-3xl border border-[#EDE7DA] shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">

                    <div class="h-2
                        {{ $service['color'] === 'coral' ? 'bg-[#F85048]' : '' }}
                        {{ $service['color'] === 'yellow' ? 'bg-[#F8B018]' : '' }}
                        {{ $service['color'] === 'teal' ? 'bg-[#008088]' : '' }}
                        {{ $service['color'] === 'purple' ? 'bg-[#8B78B8]' : '' }}">
                    </div>

                    <div class="p-6 flex flex-col flex-1">

                        <div class="flex items-start justify-between gap-3">
                            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl
                                {{ $service['color'] === 'coral' ? 'bg-[#F85048]/10' : '' }}
                                {{ $service['color'] === 'yellow' ? 'bg-[#F8B018]/15' : '' }}
                                {{ $service['color'] === 'teal' ? 'bg-[#008088]/10' : '' }}
                                {{ $service['color'] === 'purple' ? 'bg-[#8B78B8]/10' : '' }}">
                                {{ $service['icon'] }}
                            </div>

                            <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-[#F8F0E0] text-slate-600">
                                ADOPET
                            </span>
                        </div>

                        <p class="mt-6 text-xs font-bold tracking-wide text-[#008088] uppercase">
                            {{ $service['subtitle'] }}
                        </p>

                        <h3 class="mt-2 text-xl font-extrabold text-slate-800">
                            {{ $service['name'] }}
                        </h3>

                        <p class="mt-3 text-sm leading-relaxed text-slate-500">
                            {{ $service['description'] }}
                        </p>

                        <div class="mt-5 space-y-3">
                            @foreach($service['features'] as $feature)
                                <div class="flex items-start gap-2 text-sm text-slate-600">
                                    <span class="text-[#008088] font-bold">✓</span>
                                    <span>{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-auto pt-7">
                            <a href="{{ $bookingUrl }}"
                               class="flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl font-bold text-sm text-white
                               {{ $service['color'] === 'coral' ? 'bg-[#F85048] hover:bg-[#DF403A]' : '' }}
                               {{ $service['color'] === 'yellow' ? 'bg-[#D99A08] hover:bg-[#BD8505]' : '' }}
                               {{ $service['color'] === 'teal' ? 'bg-[#008088] hover:bg-[#006B72]' : '' }}
                               {{ $service['color'] === 'purple' ? 'bg-[#8B78B8] hover:bg-[#75629F]' : '' }}
                               transition-all duration-200 shadow-sm hover:shadow-md">
                                Booking Sekarang
                                <span>→</span>
                            </a>
                        </div>

                    </div>
                </div>

            @endforeach

        </div>
    </div>
</section>

<section class="bg-[#008088] py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="text-4xl mb-4">🐶 🐱</div>

        <h2 class="text-2xl sm:text-3xl font-extrabold text-white">
            Sayangi Mereka dengan Perawatan Terbaik
        </h2>

        <p class="mt-3 text-sm sm:text-base text-white/80 max-w-2xl mx-auto">
            Karena setiap hewan peliharaan berhak mendapatkan perhatian,
            kasih sayang, dan perawatan yang baik.
        </p>

        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 mt-7 px-7 py-3 rounded-full bg-[#F8B018] hover:bg-[#E7A00A] text-slate-900 font-extrabold text-sm transition-colors shadow-md">
            Kembali ke Beranda
            <span>→</span>
        </a>
    </div>
</section>

@endsection
