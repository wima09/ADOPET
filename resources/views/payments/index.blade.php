
@extends('layouts.app')

@section('title', 'Kelola Pembayaran - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="adopet-container">

        <div class="mt-6 mb-8">
            <p class="text-sm font-bold text-[#8B5E3C] uppercase tracking-wider">
                {{ Auth::user()->role === 'admin' ? 'ADMIN PANEL' : 'SHELTER PANEL' }}
            </p>

            <h1 class="text-3xl font-extrabold text-[#2F5D3A] mt-2">
                Kelola Pembayaran
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                {{ Auth::user()->role === 'admin'
                    ? 'Periksa dan verifikasi seluruh transaksi pembayaran pengguna.'
                    : 'Periksa dan verifikasi pembayaran Adopsi dan Grooming dari shelter Anda.' }}
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-xl bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl bg-red-100 p-4 text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="adopet-card overflow-hidden">

            <div class="p-5 border-b border-[#E9E0D0]">
                <h2 class="font-bold text-[#2F5D3A]">
                    Daftar Transaksi
                </h2>
            </div>

            @forelse ($payments as $payment)
                <div class="p-5 border-b border-[#E9E0D0] last:border-0">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div class="space-y-2">
                            <p class="font-bold text-[#2F5D3A]">
                                Transaksi #{{ $payment->id }}
                            </p>

                            <p class="text-sm text-gray-600">
                                Pengguna: {{ $payment->user->name ?? 'Tidak diketahui' }}
                            </p>

                            <p class="text-sm text-gray-600">
                                Layanan:
                                {{ [
                                    'adoption' => 'Adopsi Hewan',
                                    'grooming' => 'Grooming',
                                    'doctor' => 'Layanan Dokter',
                                ][$payment->service_type] ?? ucfirst($payment->service_type) }}
                            </p>

                            @if ($payment->payable instanceof \App\Models\AdoptionApplication)
                                <p class="text-sm text-gray-600">
                                    Hewan:
                                    <span class="font-semibold">
                                        {{ $payment->payable->pet->name ?? 'Tidak diketahui' }}
                                    </span>
                                </p>
                            @elseif ($payment->payable instanceof \App\Models\GroomingRequest)
                                <p class="text-sm text-gray-600">
                                    Hewan:
                                    <span class="font-semibold">
                                        {{ $payment->payable->pet->name ?? 'Tidak diketahui' }}
                                    </span>
                                </p>
                                <p class="text-sm text-gray-600">
                                    Jenis Grooming:
                                    {{ $payment->payable->service_name }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    Jadwal:
                                    {{ $payment->payable->booking_date->format('d/m/Y') }}
                                    - {{ substr($payment->payable->booking_time, 0, 5) }}
                                </p>
                            @endif

                            <p class="text-lg font-extrabold text-[#2F5D3A]">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </p>

                            <p class="text-xs text-gray-400">
                                {{ $payment->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 lg:min-w-64">

                            @if ($payment->status === 'verified')
                                <span class="text-center rounded-full bg-green-100 px-4 py-2 text-sm font-bold text-green-700">
                                    Terverifikasi
                                </span>
                            @elseif ($payment->status === 'rejected')
                                <span class="text-center rounded-full bg-red-100 px-4 py-2 text-sm font-bold text-red-700">
                                    Ditolak
                                </span>
                            @else
                                <span class="text-center rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-700">
                                    Menunggu Verifikasi
                                </span>
                            @endif

                            @if ($payment->status === 'rejected' && $payment->admin_notes)
                                <div class="rounded-xl bg-red-50 border border-red-200 p-3">
                                    <p class="text-xs font-bold text-red-800">
                                        Alasan Penolakan
                                    </p>
                                    <p class="text-sm text-red-700 mt-1">
                                        {{ $payment->admin_notes }}
                                    </p>
                                </div>
                            @endif

                            @if ($payment->proof_path)
                                <a href="{{ Storage::disk('public')->url($payment->proof_path) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="adopet-button-outline text-sm">
                                    Lihat Bukti Transfer
                                </a>
                            @else
                                <span class="text-center text-xs text-gray-400">
                                    Belum ada bukti transfer
                                </span>
                            @endif

                            <a href="{{ route('payments.show', $payment) }}"
                               class="text-center text-sm font-semibold text-[#2F5D3A] hover:underline">
                                Detail Transaksi
                            </a>

                            @if ($payment->status === 'pending' && $payment->proof_path)
                                <form
                                    action="{{ Auth::user()->role === 'admin'
                                        ? route('admin.payments.verify', $payment)
                                        : route('shelter.payments.verify', $payment) }}"
                                    method="POST"
                                    class="space-y-2">

                                    @csrf
                                    @method('PATCH')

                                    <textarea
                                        name="admin_notes"
                                        rows="2"
                                        placeholder="Catatan verifikasi (opsional)"
                                        class="w-full border border-[#E9E0D0] rounded-xl p-3 text-sm"></textarea>

                                    <button type="submit" name="status" value="verified"
                                            class="adopet-button w-full">
                                        Verifikasi Pembayaran
                                    </button>

                                    <button type="submit" name="status" value="rejected"
                                            class="w-full rounded-xl border border-red-300 text-red-600 font-bold p-3 hover:bg-red-50"
                                            onclick="return confirm('Tolak pembayaran ini?')">
                                        Tolak Pembayaran
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center">
                    <h3 class="font-bold text-[#2F5D3A]">
                        Belum Ada Transaksi
                    </h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Transaksi pembayaran akan muncul di sini.
                    </p>
                </div>
            @endforelse

            @if ($payments->hasPages())
                <div class="p-5">
                    {{ $payments->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
