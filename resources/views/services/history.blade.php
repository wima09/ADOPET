
@extends('layouts.app')

@section('title', 'Riwayat Layanan - ADOPET')

@section('content')
<div class="min-h-screen bg-[#F8F0E0] py-10">
    <div class="max-w-5xl mx-auto px-5">

        {{-- HEADER --}}
        <div class="mb-8">
            <span class="text-sm font-semibold tracking-wider text-[#C8352E]">
                ADOPET SERVICES
            </span>

            <h1 class="text-3xl font-bold text-[#008088] mt-2">
                Riwayat Layanan
            </h1>

            <p class="text-gray-600 mt-2">
                Pantau seluruh layanan dokter dan shelter yang kamu gunakan.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-200 text-green-800 p-4 rounded-xl mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                {{ session('error') }}
            </div>
        @endif

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ================================================= --}}
        {{-- LAYANAN DOKTER --}}
        {{-- ================================================= --}}

        <section class="mb-12">

            <div class="flex items-center gap-3 mb-6">
                <div class="bg-[#008088] text-white p-3 rounded-xl">
                    ✚
                </div>

                <div>
                    <h2 class="text-xl font-bold text-[#008088]">
                        Layanan Dokter
                    </h2>

                    <p class="text-sm text-gray-500">
                        Konsultasi, vaksinasi, dan pemeriksaan kesehatan
                    </p>
                </div>
            </div>

            @forelse ($consultations as $item)

                <div class="bg-white rounded-2xl shadow-sm border border-[#EADFC8] p-6 mb-5">

                    {{-- JUDUL DAN STATUS --}}
                    <div class="flex justify-between items-start flex-wrap gap-3">

                        <div>
                            <h3 class="font-bold text-lg text-[#008088]">
                                {{ ucfirst(str_replace('_', ' ', $item->service_type)) }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Dokter:
                                {{ $item->doctor->name ?? 'Tidak tersedia' }}
                            </p>
                        </div>

                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $item->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $item->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $item->status === 'approved' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ in_array($item->status, ['rejected', 'cancelled']) ? 'bg-red-100 text-red-700' : '' }}">

                            {{ match ($item->status) {
                                'pending' => 'Menunggu Konfirmasi',
                                'approved' => 'Disetujui',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                                default => ucfirst($item->status),
                            } }}

                        </span>
                    </div>

                    <div class="border-t border-gray-100 my-5"></div>

                    {{-- DETAIL KONSULTASI --}}
                    <div class="grid sm:grid-cols-2 gap-4 text-sm">

                        <div>
                            <p class="text-gray-500">Nama Hewan</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $item->pet->name ?? $item->externalPet->pet_name ?? 'Tidak tersedia' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Tanggal</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ \Carbon\Carbon::parse($item->consultation_date)->format('d-m-Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Waktu</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ substr($item->consultation_time, 0, 5) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Dokter</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $item->doctor->name ?? 'Tidak tersedia' }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-gray-500">Alasan Konsultasi</p>
                            <p class="text-gray-700 mt-1">
                                {{ $item->reason }}
                            </p>
                        </div>

                    </div>

                    {{-- TOMBOL BATAL KONSULTASI --}}
                    @if ($item->status === 'pending')

                        <div class="border-t border-gray-100 mt-5 pt-5">

                            <form action="{{ route('consultations.cancel', $item) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    onclick="return confirm('Apakah kamu yakin ingin membatalkan konsultasi ini?')"
                                    class="border border-red-500 text-red-600 px-5 py-2 rounded-lg hover:bg-red-50 transition">

                                    Batalkan Konsultasi

                                </button>

                            </form>

                        </div>

                    @endif

                </div>

            @empty

                <div class="bg-white rounded-2xl border border-[#EADFC8] p-8 text-center">
                    <div class="text-4xl mb-3">🩺</div>

                    <h3 class="font-semibold text-gray-700">
                        Belum Ada Riwayat Layanan Dokter
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Pengajuan konsultasi, vaksinasi, dan pemeriksaan kesehatan akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </section>


        {{-- ================================================= --}}
        {{-- LAYANAN SHELTER --}}
        {{-- ================================================= --}}

        <section>

            <div class="flex items-center gap-3 mb-6">
                <div class="bg-[#C8352E] text-white p-3 rounded-xl">
                    🐾
                </div>

                <div>
                    <h2 class="text-xl font-bold text-[#008088]">
                        Layanan Shelter
                    </h2>

                    <p class="text-sm text-gray-500">
                        Riwayat booking Grooming hewan
                    </p>
                </div>
            </div>

            @forelse ($groomingRequests as $item)

                <div class="bg-white rounded-2xl shadow-sm border border-[#EADFC8] p-6 mb-5">

                    {{-- JUDUL DAN STATUS --}}
                    <div class="flex justify-between items-start flex-wrap gap-3">

                        <div>
                            <h3 class="font-bold text-lg text-[#008088]">
                                {{ $item->service_name }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Layanan Grooming
                            </p>
                        </div>

                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $item->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $item->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $item->status === 'priced' ? 'bg-orange-100 text-orange-700' : '' }}
                            {{ $item->status === 'approved' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ in_array($item->status, ['rejected', 'cancelled']) ? 'bg-red-100 text-red-700' : '' }}">

                            {{ match ($item->status) {
                                'pending' => 'Menunggu Konfirmasi Shelter',
                                'priced' => 'Menunggu Persetujuan Harga',
                                'approved' => 'Menunggu Pelaksanaan Grooming',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                                default => ucfirst($item->status),
                            } }}

                        </span>

                    </div>

                    <div class="border-t border-gray-100 my-5"></div>

                    {{-- DETAIL GROOMING --}}
                    <div class="grid sm:grid-cols-2 gap-4 text-sm">

                        <div>
                            <p class="text-gray-500">Nama Hewan</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $item->pet->name ?? 'Tidak tersedia' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Shelter</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $item->shelter->name ?? 'Tidak tersedia' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Tanggal Booking</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $item->booking_date
                                    ? \Carbon\Carbon::parse($item->booking_date)->format('d-m-Y')
                                    : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Waktu Booking</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $item->booking_time
                                    ? substr($item->booking_time, 0, 5)
                                    : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Tarif Grooming</p>
                            <p class="font-bold text-lg text-[#008088] mt-1">
                                {{ $item->amount
                                    ? 'Rp ' . number_format($item->amount, 0, ',', '.')
                                    : 'Belum ditentukan' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500">Status Pembayaran</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                @php
                                    $latestPayment = $item->payments
                                        ->sortByDesc('created_at')
                                        ->first();
                                @endphp

                                @if (!$latestPayment)
                                    Belum ada tagihan
                                @else
                                    {{ match ($latestPayment->status) {
                                        'pending' => 'Menunggu Pembayaran',
                                        'verified' => 'Pembayaran Terverifikasi',
                                        'rejected' => 'Pembayaran Ditolak',
                                        default => ucfirst($latestPayment->status),
                                    } }}
                                @endif
                            </p>
                        </div>

                        @if ($item->description)
                            <div class="sm:col-span-2">
                                <p class="text-gray-500">Deskripsi Booking</p>
                                <p class="text-gray-700 mt-1">
                                    {{ $item->description }}
                                </p>
                            </div>
                        @endif

                        @if ($item->shelter_notes)
                            <div class="sm:col-span-2">
                                <p class="text-gray-500">Catatan Shelter</p>
                                <p class="text-gray-700 mt-1">
                                    {{ $item->shelter_notes }}
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- TOMBOL PERSETUJUAN HARGA --}}
                    @if ($item->status === 'priced')

                        <div class="border-t border-gray-100 mt-5 pt-5">

                            <div class="bg-[#F0FAFA] rounded-xl p-4 mb-4">
                                <p class="text-sm text-gray-600">
                                    Shelter telah menentukan tarif Grooming.
                                    Silakan periksa harga sebelum menyetujuinya.
                                </p>

                                <p class="text-2xl font-bold text-[#008088] mt-2">
                                    Rp {{ number_format($item->amount, 0, ',', '.') }}
                                </p>
                            </div>

                            <form action="{{ route('grooming.accept-price', $item) }}"
                                  method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    onclick="return confirm('Apakah kamu menyetujui tarif Grooming ini dan ingin melanjutkan pembayaran?')"
                                    class="bg-[#008088] text-white px-5 py-3 rounded-lg font-semibold hover:bg-[#00666D] transition">

                                    Setujui Harga dan Lanjut Pembayaran

                                </button>

                            </form>

                        </div>

                    @endif

                    {{-- INFORMASI TARIF AWAL --}}
                    @if ($item->status === 'pending')

                        <div class="border-t border-gray-100 mt-5 pt-5">
                            <p class="text-sm text-gray-500">
                                Tarif awal Grooming:
                            </p>

                            <p class="text-xl font-bold text-[#008088] mt-1">
                                Rp {{ number_format($item->amount, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-gray-500 mt-2">
                                Tarif dapat disesuaikan oleh shelter sebelum kamu menyetujuinya.
                            </p>
                        </div>
                    @endif

                    {{-- TOMBOL BATALKAN BOOKING GROOMING --}}
                    @if (
                        in_array($item->status, ['pending', 'priced'], true)
                        && !$item->payments->contains(
                            fn ($payment) => in_array($payment->status, ['pending', 'verified'], true)
                        )
                    )

                        <div class="border-t border-gray-100 mt-5 pt-5">

                            <form action="{{ route('grooming.cancel', $item) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    onclick="return confirm('Apakah kamu yakin ingin membatalkan booking Grooming ini?')"
                                    class="border border-red-500 text-red-600 px-5 py-3 rounded-lg font-semibold hover:bg-red-50 transition">

                                    Batalkan Booking Grooming

                                </button>

                            </form>

                            <p class="text-xs text-gray-500 mt-2">
                                Booking hanya dapat dibatalkan sebelum pembayaran dibuat.
                            </p>

                        </div>

                    @endif

                </div>

            @empty

                <div class="bg-white rounded-2xl border border-[#EADFC8] p-8 text-center">
                    <div class="text-4xl mb-3">🐾</div>

                    <h3 class="font-semibold text-gray-700">
                        Belum Ada Riwayat Layanan Shelter
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Booking Grooming yang kamu ajukan akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </section>

    </div>
</div>
@endsection
