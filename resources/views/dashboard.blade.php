@php
$statusLabels = [
'pending' => 'Menunggu',
'approved' => 'Disetujui',
'rejected' => 'Ditolak',
'cancelled' => 'Dibatalkan',
'completed' => 'Selesai',
];

$statusClasses = [
'pending' => 'bg-amber-50 text-amber-700',
'approved' => 'bg-[#EAF1E8] text-[#2F5D3A]',
'rejected' => 'bg-red-50 text-red-700',
'cancelled' => 'bg-stone-100 text-stone-600',
'completed' => 'bg-[#F1E6D6] text-[#5C3D2A]',
];

$cardColumns = count($cards) === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3';
@endphp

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

            {{-- Banner --}}
            <div class="relative overflow-hidden rounded-3xl bg-[#2F5D3A] p-7 sm:p-10 mb-8 shadow-lg">
                <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-white/5"></div>
                <div class="absolute right-28 -bottom-24 w-56 h-56 rounded-full bg-white/5"></div>

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#D5E3D4] bg-white/10 px-4 py-2 rounded-full">
                        <span>🐾</span>
                        {{ $hero['badge'] }}
                    </span>

                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-5 leading-tight">
                        {{ $hero['title'] }}
                        <span class="text-[#B8D0B5]">{{ $hero['highlight'] }}</span>
                    </h1>

                    <p class="text-[#E0E9DF] mt-4 leading-relaxed text-sm sm:text-base">
                        {{ $hero['text'] }}
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ $hero['button_url'] }}"
                            class="inline-flex items-center gap-2 bg-[#FAF5EC] text-[#2F5D3A] px-5 py-3 rounded-xl font-bold text-sm hover:bg-[#E8EEE5] transition">
                            {{ $hero['button_label'] }}
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Statistik (admin, shelter, dokter) --}}
            @if (count($cards) > 0)
            <div class="flex items-end justify-between mb-5">
                <div>
                    <p class="text-sm font-semibold text-[#A67C52] uppercase tracking-wider">
                        Ringkasan
                    </p>
                    <h3 class="text-2xl font-bold text-[#2F5D3A] mt-1">
                        Statistik ADOPET
                    </h3>
                </div>

                <span class="hidden sm:inline-block text-sm text-[#829087]">
                    Data terkini
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 {{ $cardColumns }} gap-5">
                @foreach ($cards as $card)
                <div class="bg-white rounded-2xl p-6 border border-[#E9EDE7] shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <div class="w-12 h-12 rounded-xl bg-[#EAF1E8] flex items-center justify-center text-2xl">
                            {{ $card['icon'] }}
                        </div>
                        <span class="text-xs font-semibold text-[#8B5E3C] bg-[#F1E6D6] px-3 py-1.5 rounded-full">
                            {{ $card['tag'] }}
                        </span>
                    </div>

                    <p class="text-sm font-medium text-[#7B897E] mt-6">
                        {{ $card['label'] }}
                    </p>

                    <div class="flex items-end gap-2 mt-1">
                        <h4 class="text-4xl font-extrabold text-[#2F5D3A]">
                            {{ $card['value'] }}
                        </h4>
                        <span class="text-sm text-[#829087] mb-1">{{ $card['unit'] }}</span>
                    </div>

                    <p class="text-xs text-[#829087] mt-2">
                        {{ $card['note'] }}
                    </p>

                    <div class="h-1.5 bg-[#EDF1EA] rounded-full mt-4 overflow-hidden">
                        @if ($card['percent'] !== null)
                        <div class="h-full bg-[#A67C52] rounded-full"
                            style="width: {{ $card['percent'] }}%"></div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Panel riwayat dan status --}}
            <div class="grid grid-cols-1 {{ count($sections) > 1 ? 'lg:grid-cols-2' : '' }} gap-5 {{ count($cards) > 0 ? 'mt-8' : '' }}">
                @foreach ($sections as $section)
                <div class="bg-white rounded-2xl border border-[#E9EDE7] shadow-sm p-6">

                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-lg font-bold text-[#2F5D3A]">
                            {{ $section['title'] }}
                        </h3>

                        @if (!empty($section['link']) && !in_array(Auth::user()->role, ['adopter', 'doctor']))
                            <a href="{{ $section['link']['url'] }}"
                                class="text-sm font-semibold text-[#8B5E3C] hover:text-[#5C3D2A] transition whitespace-nowrap">
                                {{ $section['link']['label'] }} →
                            </a>
                        @endif
                    </div>

                    {{-- Jumlah per status --}}
                    @if (!empty($section['counts']))
                        <div class="mt-5 w-full"
                            style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px;">

                            @foreach ($section['counts'] as $status => $total)
                                <div class="w-full rounded-xl p-3 text-center
                                    {{ $statusClasses[$status] ?? 'bg-stone-100 text-stone-600' }}">

                                    <p class="text-2xl font-extrabold">
                                        {{ $total }}
                                    </p>

                                    <p class="text-xs font-semibold mt-1">
                                        {{ $statusLabels[$status] ?? ucfirst($status) }}
                                    </p>

                                </div>
                            @endforeach

                        </div>
                    @endif
                   
                    {{-- Daftar riwayat dengan carousel --}}
                    <div class="mt-5">

                        @if (count($section['items']) > 0)

                            <div x-data="{ currentIndex: 0 }">

                                @foreach ($section['items'] as $index => $item)
                                    @php $tag = $item['url'] ? 'a' : 'div'; @endphp

                                    <{{ $tag }}
                                        @if ($item['url']) href="{{ $item['url'] }}" @endif
                                        x-show="currentIndex === {{ $index }}"
                                        x-cloak
                                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl border border-[#E9EDE7] bg-[#FAF8F2] p-5 transition">

                                        <div class="min-w-0 flex-1">
                                            <p class="text-base font-bold text-[#2F5D3A]">
                                                {{ $item['title'] }}
                                            </p>

                                            <p class="text-sm text-[#718075] mt-2">
                                                {{ $item['subtitle'] }}
                                            </p>

                                            <p class="text-xs text-[#829087] mt-2">
                                                {{ $item['date'] }}
                                            </p>
                                        </div>

                                        <div class="shrink-0">
                                            <span class="inline-flex items-center text-xs font-bold px-4 py-2 rounded-full {{ $statusClasses[$item['status']] ?? 'bg-stone-100 text-stone-600' }}">
                                                {{ $statusLabels[$item['status']] ?? ucfirst($item['status']) }}
                                            </span>
                                        </div>

                                    </{{ $tag }}>

                                @endforeach

                                @if (count($section['items']) > 1)
                                    <div class="flex items-center justify-between mt-4">

                                        <button
                                            type="button"
                                            x-on:click="currentIndex = currentIndex === 0 ? {{ count($section['items']) - 1 }} : currentIndex - 1"
                                            class="text-sm font-semibold text-[#2F5D3A] hover:text-[#A67C52]">
                                            &larr; Sebelumnya
                                        </button>

                                        <span class="text-xs text-[#829087]"
                                            x-text="(currentIndex + 1) + ' dari {{ count($section['items']) }}'">
                                        </span>

                                        <button
                                            type="button"
                                            x-on:click="currentIndex = currentIndex === {{ count($section['items']) - 1 }} ? 0 : currentIndex + 1"
                                            class="text-sm font-semibold text-[#2F5D3A] hover:text-[#A67C52]">
                                            Berikutnya &rarr;
                                        </button>

                                    </div>
                                @endif

                            </div>

                        @else

                            <p class="py-6 text-sm text-center text-[#829087]">
                                {{ $section['empty'] }}
                            </p>

                        @endif

                    </div>

                </div>
                @endforeach
            </div>

            {{-- Tentang --}}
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

                    <a href="{{ $hero['button_url'] }}"
                        class="mt-6 inline-flex items-center justify-center gap-2 bg-[#2F5D3A] text-white px-5 py-3 rounded-xl font-semibold text-sm hover:bg-[#1F4128] transition">
                        {{ $hero['button_label'] }}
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