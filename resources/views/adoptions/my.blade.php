@extends('layouts.app')

@section('title', 'Pengajuan Adopsi Saya - ADOPET')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-6">

    {{-- Header --}}
    <div class="rounded-3xl border border-cream-dark bg-white p-6 shadow-sm sm:p-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex rounded-full bg-teal-light px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-teal-dark">
                🐾 ADOPET ADOPTER
            </span>
            <h1 class="font-display mt-2 text-2xl font-bold text-teal-dark sm:text-3xl">
                Pengajuan Adopsi Saya
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Monitor status pengajuan adopsi kamu.
            </p>
        </div>

        <a href="{{ route('pets.index') }}"
           class="inline-flex items-center gap-2 rounded-xl bg-coral px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-coral-dark">
            Cari Hewan <span>→</span>
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="rounded-2xl border border-teal/30 bg-teal-light/70 px-5 py-4 text-sm font-bold text-teal-dark">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl border border-coral/30 bg-coral-light px-5 py-4 text-sm font-bold text-coral-dark">
            {{ session('error') }}
        </div>
    @endif

    {{-- Daftar Pengajuan --}}
    <div class="space-y-4">
        @forelse($applications as $application)
            @php
                $badgeStyle = match($application->status) {
                    'approved' => 'bg-teal-light text-teal-dark',
                    'rejected', 'cancelled' => 'bg-coral-light text-coral-dark',
                    default => 'bg-yellow-light text-yellow-dark',
                };

                $statusLabel = match($application->status) {
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    'cancelled' => 'Dibatalkan',
                    default => ucfirst($application->status),
                };

                $hasVerifiedPayment = $application->payments
                    ->contains(function ($payment) {
                        return $payment->service_type === 'adoption'
                            && $payment->status === 'verified';
                    });

                $canCancel = $application->status === 'pending'
                    || (
                        $application->status === 'approved'
                        && $application->pet
                        && $application->pet->status === 'proses_adopsi'
                        && !$hasVerifiedPayment
                    );
            @endphp

            <div class="rounded-3xl border border-cream-dark bg-white p-5 shadow-sm transition hover:shadow-md sm:p-6">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start">

                    {{-- Foto Hewan --}}
                    <div class="h-28 w-full shrink-0 overflow-hidden rounded-2xl border border-cream-dark bg-cream-light sm:h-28 sm:w-28">
                        @if($application->pet && $application->pet->image)
                            <img
                                src="{{ filter_var($application->pet->image, FILTER_VALIDATE_URL) ? $application->pet->image : asset('storage/'.$application->pet->image) }}"
                                alt="{{ $application->pet->name }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <div class="flex h-full w-full items-center justify-center text-3xl">
                                🐾
                            </div>
                        @endif
                    </div>

                    {{-- Detail & Aksi --}}
                    <div class="flex-1 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <h2 class="font-display text-xl font-bold text-teal-dark">
                                    {{ $application->pet->name ?? 'Hewan' }}
                                </h2>
                                <p class="text-sm font-semibold text-slate-600">
                                    {{ $application->shelter->name ?? 'Shelter' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Diajukan: {{ $application->created_at->format('d M Y H:i') }}
                                </p>
                            </div>

                            <span class="inline-flex rounded-full px-3.5 py-1 text-xs font-extrabold {{ $badgeStyle }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        {{-- Informasi Pembayaran jika Disetujui --}}
                        @if ($application->status === 'approved' && $application->pet)
                            @php
                                $payment = $application->payments
                                    ->where('service_type', 'adoption')
                                    ->first();
                            @endphp

                            @if ($application->pet->adoption_fee > 0 && $payment)
                                <div class="rounded-2xl border border-cream-dark bg-cream-light p-4">
                                    <p class="text-sm font-bold text-slate-700">
                                        Status Pembayaran:
                                        @if ($payment->status === 'verified')
                                            <span class="text-teal">Berhasil diverifikasi</span>
                                        @elseif ($payment->status === 'rejected')
                                            <span class="text-coral-dark">Ditolak - Perlu unggah ulang</span>
                                        @else
                                            <span class="text-yellow-dark">Menunggu verifikasi</span>
                                        @endif
                                    </p>

                                    <div class="mt-3">
                                        <a href="{{ route('payments.show', $payment) }}"
                                           class="inline-flex items-center rounded-xl bg-teal px-4 py-2.5 text-xs font-bold text-white transition hover:bg-teal-dark">
                                            @if ($payment->status === 'rejected')
                                                Unggah Ulang Bukti
                                            @elseif ($payment->status === 'verified')
                                                Lihat Pembayaran
                                            @else
                                                Bayar / Lihat Pembayaran
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            @elseif ($application->pet->adoption_fee == 0)
                                <div class="rounded-2xl bg-teal-light/60 px-4 py-3 text-xs font-bold text-teal-dark sm:text-sm">
                                    Adopsi gratis telah diselesaikan.
                                </div>
                            @endif
                        @endif

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            @if ($canCancel)
                                <form
                                    action="{{ route('adoptions.cancel', $application) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pengajuan adopsi ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="inline-flex items-center rounded-xl border border-coral/40 bg-coral-light px-4 py-2 text-xs font-bold text-coral-dark transition hover:bg-coral hover:text-white">
                                        Batalkan Pengajuan
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('pets.index') }}"
                               class="inline-flex items-center rounded-xl border border-teal px-4 py-2 text-xs font-bold text-teal transition hover:bg-teal-light/60">
                                Cari Hewan Lain →
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="rounded-3xl border border-dashed border-cream-dark bg-white px-6 py-14 text-center shadow-sm">
                <div class="text-5xl">🐾</div>
                <h2 class="font-display mt-4 text-xl font-bold text-teal-dark">
                    Belum ada pengajuan
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Kamu belum mengajukan adopsi hewan.
                </p>
                <a href="{{ route('pets.index') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-coral px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-coral-dark">
                    Cari Hewan →
                </a>
            </div>
        @endforelse
    </div>

    @if(method_exists($applications, 'links'))
        <div class="pt-2">
            {{ $applications->links() }}
        </div>
    @endif

</div>
@endsection