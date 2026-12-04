@extends('layouts.app')

@section('title', 'Rekap Penghasilan ADOPET')

@section('content')
<div class="min-h-screen bg-[#F8F0E0] py-10">
    <div class="max-w-7xl mx-auto px-5">

        <div class="mb-8">
            <p class="text-sm font-semibold text-[#008088]">
                ADOPET REPORT
            </p>

            <h1 class="text-3xl font-bold text-gray-800 mt-2">
                Rekap Penghasilan
            </h1>

            <p class="text-gray-500 mt-2">
                Ringkasan transaksi pembayaran yang telah diverifikasi.
            </p>
        </div>

        {{-- Filter tanggal --}}
        <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
            <form method="GET"
                action="{{ url()->current() }}"
                class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Dari tanggal
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="{{ $startDate }}"
                        max="{{ now()->toDateString() }}"
                        class="w-full rounded-lg border-gray-300 focus:border-[#008088] focus:ring-[#008088]"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Sampai tanggal
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        value="{{ $endDate }}"
                        max="{{ now()->toDateString() }}"
                        class="w-full rounded-lg border-gray-300 focus:border-[#008088] focus:ring-[#008088]"
                    >
                </div>

                <div class="flex gap-2">
                    <button
                        type="submit"
                        class="px-6 py-3 rounded-lg bg-[#008088] text-white font-semibold hover:bg-[#00646A]">
                        Terapkan
                    </button>

                    <a
                        href="{{ url()->current() }}"
                        class="px-6 py-3 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <p class="text-sm text-gray-500">Total Penghasilan</p>
                <h2 class="text-2xl font-bold text-[#008088] mt-3">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <p class="text-sm text-gray-500">Total Transaksi</p>
                <h2 class="text-2xl font-bold text-gray-800 mt-3">
                    {{ $totalTransactions }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <p class="text-sm text-gray-500">Penghasilan Adopsi</p>
                <h2 class="text-xl font-bold text-gray-800 mt-3">
                    Rp {{ number_format($adoptionIncome, 0, ',', '.') }}
                </h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <p class="text-sm text-gray-500">Penghasilan Grooming</p>
                <h2 class="text-xl font-bold text-gray-800 mt-3">
                    Rp {{ number_format($groomingIncome, 0, ',', '.') }}
                </h2>
            </div>
        </div>

        {{-- Penghasilan konsultasi --}}
        @if($role === 'admin')
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <p class="text-sm text-gray-500">
                    Penghasilan Konsultasi
                </p>

                <h2 class="text-xl font-bold text-gray-800 mt-2">
                    Rp {{ number_format($consultationIncome, 0, ',', '.') }}
                </h2>
            </div>
        @endif

        {{-- Tabel transaksi --}}
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <div class="p-6 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-800">
                    Rincian Transaksi
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                    sampai {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4">Tanggal Verifikasi</th>
                            <th class="px-6 py-4">Pengguna</th>
                            <th class="px-6 py-4">Jenis Layanan</th>
                            <th class="px-6 py-4">Nama Hewan</th>
                            <th class="px-6 py-4">Jumlah</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse($payments as $payment)
                            @php
                                $jenis = match ($payment->payable_type) {
                                    \App\Models\AdoptionApplication::class => 'Adopsi',
                                    \App\Models\GroomingRequest::class => 'Grooming',
                                    \App\Models\ConsultationRequest::class => 'Konsultasi',
                                    default => $payment->service_type ?? 'Layanan',
                                };

                                $namaHewan = $payment->payable?->pet?->name
                                    ?? $payment->payable?->pet_name
                                    ?? '-';
                            @endphp

                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $payment->verified_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $payment->user?->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $jenis }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $namaHewan }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-gray-800 whitespace-nowrap">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        Terverifikasi
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada transaksi terverifikasi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($payments->isNotEmpty())
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="4"
                                    class="px-6 py-4 font-bold text-gray-800 text-right">
                                    Total Penghasilan
                                </td>

                                <td colspan="2"
                                    class="px-6 py-4 font-bold text-[#008088]">
                                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>

    </div>
</div>
@endsection