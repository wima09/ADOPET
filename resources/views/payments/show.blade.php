
@extends('layouts.app')

@section('title', 'Detail Pembayaran - ADOPET')

@section('content')
<div class="min-h-screen bg-[#F8F0E0] py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">

        <div class="mt-6 mb-6">
            <p class="text-sm font-bold text-[#C8352E] uppercase tracking-wider">
                ADOPET PAYMENT
            </p>
            <h1 class="text-3xl font-extrabold text-[#008088] mt-2">
                Detail Pembayaran
            </h1>
            <p class="text-sm text-gray-500 mt-2">
                Periksa informasi pembayaran dan unggah bukti transfer.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="adopet-card p-6 sm:p-8 space-y-5">

            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold text-[#008088]">
                    Informasi Transaksi
                </h2>

                @if ($payment->status === 'verified')
                    <span class="rounded-full bg-green-100 px-4 py-2 text-xs font-bold text-green-700">
                        Berhasil
                    </span>
                @elseif ($payment->status === 'rejected')
                    <span class="rounded-full bg-red-100 px-4 py-2 text-xs font-bold text-red-700">
                        Ditolak
                    </span>
                @else
                    <span class="rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-700">
                        Menunggu Verifikasi
                    </span>
                @endif
            </div>

            <div class="divide-y divide-[#EADFC8]">

                <div class="flex justify-between gap-4 py-4">
                    <span class="text-sm text-gray-500">ID Transaksi</span>
                    <span class="text-sm font-bold">#{{ $payment->id }}</span>
                </div>

                <div class="flex justify-between gap-4 py-4">
                    <span class="text-sm text-gray-500">Jenis Layanan</span>
                    <span class="text-sm font-bold">
                        {{ [
                            'adoption' => 'Adopsi Hewan',
                            'grooming' => 'Grooming',
                            'doctor' => 'Layanan Dokter',
                        ][$payment->service_type] ?? ucfirst($payment->service_type) }}
                    </span>
                </div>

                @if ($payment->payable instanceof \App\Models\AdoptionApplication)
                    <div class="flex justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Nama Hewan</span>
                        <span class="text-sm font-bold">
                            {{ $payment->payable->pet->name ?? 'Tidak diketahui' }}
                        </span>
                    </div>

                @elseif ($payment->payable instanceof \App\Models\GroomingRequest)
                    <div class="flex justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Nama Hewan</span>
                        <span class="text-sm font-bold">
                            {{ $payment->payable->pet->name ?? 'Tidak diketahui' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Jenis Grooming</span>
                        <span class="text-sm font-bold text-right">
                            {{ $payment->payable->service_name }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Shelter</span>
                        <span class="text-sm font-bold">
                            {{ $payment->payable->shelter->name ?? '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Tanggal Booking</span>
                        <span class="text-sm font-bold">
                            {{ $payment->payable->booking_date
                                ? \Carbon\Carbon::parse($payment->payable->booking_date)->format('d/m/Y')
                                : '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Waktu Booking</span>
                        <span class="text-sm font-bold">
                            {{ substr($payment->payable->booking_time ?? '', 0, 5) }}
                        </span>
                    </div>

                    @if ($payment->payable->shelter_notes)
                        <div class="py-4">
                            <p class="text-sm text-gray-500">Catatan Shelter</p>
                            <p class="text-sm font-semibold mt-1">
                                {{ $payment->payable->shelter_notes }}
                            </p>
                        </div>
                    @endif
                @endif

                <div class="flex justify-between gap-4 py-4">
                    <span class="text-sm text-gray-500">Metode Pembayaran</span>
                    <span class="text-sm font-bold">
                        {{ $paymentSetting->payment_label ?? 'Belum tersedia' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4 py-4">
                    <span class="text-sm text-gray-500">Tanggal Transaksi</span>
                    <span class="text-sm font-bold">
                        {{ $payment->created_at->format('d/m/Y H:i') }}
                    </span>
                </div>

            </div>

            <div class="rounded-2xl bg-[#EDF7F7] p-5">
                <p class="text-sm text-gray-500">Total Pembayaran</p>
                <p class="text-3xl font-extrabold text-[#008088] mt-2">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>

            {{-- QR CODE PEMBAYARAN --}}
            @if (
                $paymentSetting &&
                $paymentSetting->is_active &&
                $paymentSetting->qr_code_path
            )
                <div class="rounded-2xl border border-[#EADFC8] bg-white p-6 text-center">
                    <h3 class="text-lg font-bold text-[#008088]">
                        QR Code Pembayaran
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Silakan scan QR Code berikut untuk melakukan pembayaran.
                    </p>

                    <div class="flex justify-center mt-5">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($paymentSetting->qr_code_path) }}"
                            alt="QR Code Pembayaran"
                            class="w-full max-w-[280px] rounded-xl border border-[#EADFC8] p-2"
                        >
                    </div>

                    <p class="text-sm font-bold text-[#C8352E] mt-4">
                        {{ $paymentSetting->payment_label }}
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Pastikan nominal pembayaran sesuai dengan total transaksi.
                    </p>
                </div>
            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-800">
                        QR Code pembayaran belum tersedia.
                    </p>
                    <p class="text-sm text-amber-700 mt-1">
                        Silakan hubungi admin untuk mendapatkan informasi pembayaran.
                    </p>
                </div>
            @endif

            @if ($payment->status === 'rejected')
                <div class="rounded-xl bg-red-50 border border-red-200 p-4">
                    <p class="font-bold text-sm text-red-800">
                        Pembayaran Ditolak
                    </p>
                    <p class="text-sm text-red-700 mt-2">
                        Silakan periksa catatan admin dan unggah ulang bukti pembayaran.
                    </p>
                </div>
            @endif

            @if ($payment->proof_path)
                <div>
                    <h3 class="font-bold text-[#008088] mb-3">
                        Bukti Transfer Sebelumnya
                    </h3>

                    <a
                        href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payment->proof_path) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($payment->proof_path) }}"
                            alt="Bukti pembayaran"
                            class="w-full max-w-sm rounded-xl border border-[#EADFC8]"
                        >
                    </a>
                </div>
            @endif

            {{-- FORM UPLOAD BUKTI PEMBAYARAN --}}
            @if (
                auth()->user()->role === 'adopter' &&
                in_array($payment->status, ['pending', 'rejected'])
            )
                <div class="border-t border-[#EADFC8] pt-5">
                    <h3 class="font-bold text-[#008088] mb-2">
                        {{ $payment->status === 'rejected'
                            ? 'Unggah Ulang Bukti Pembayaran'
                            : 'Unggah Bukti Pembayaran' }}
                    </h3>

                    <p class="text-sm text-gray-500 mb-4">
                        Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                    </p>

                    <form
                        action="{{ route('payments.proof', $payment) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <input
                            type="file"
                            name="proof"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            required
                            class="block w-full text-sm border border-[#EADFC8] rounded-xl p-3 bg-white"
                        >

                        <button type="submit" class="adopet-button w-full mt-4">
                            Unggah Bukti Transfer
                        </button>
                    </form>
                </div>
            @endif

            @if ($payment->admin_notes)
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-4">
                    <p class="font-bold text-sm text-amber-800">
                        Catatan Verifikasi
                    </p>
                    <p class="text-sm text-amber-700 mt-2">
                        {{ $payment->admin_notes }}
                    </p>
                </div>
            @endif

            @if ($payment->status === 'verified')
                <div class="rounded-xl bg-green-50 border border-green-200 p-4">
                    <p class="font-bold text-sm text-green-800">
                        Pembayaran Terverifikasi
                    </p>
                    <p class="text-sm text-green-700 mt-2">
                        Pembayaran telah berhasil diverifikasi.
                    </p>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
