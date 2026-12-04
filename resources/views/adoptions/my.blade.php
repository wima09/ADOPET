
@extends('layouts.app')

@section('title', 'Pengajuan Adopsi Saya')

@section('content')

<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET ADOPTER</span>
                <h1>Pengajuan Adopsi Saya</h1>
                <p>Monitor status pengajuan adopsi kamu.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="notice-box">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="notice-box">
                {{ session('error') }}
            </div>
        @endif

        <div class="adoption-history-list">

            @forelse($applications as $application)

                <div class="adoption-history-card">

                    <div class="adoption-history-pet">

                        @if($application->pet && $application->pet->image)
                            <img
                                src="{{ filter_var($application->pet->image, FILTER_VALIDATE_URL) ? $application->pet->image : asset('storage/'.$application->pet->image) }}"
                                alt="{{ $application->pet->name }}"
                            >
                        @else
                            <div class="adoption-summary-placeholder">
                                🐾
                            </div>
                        @endif

                    </div>

                    <div class="adoption-history-content">

                        <h3>
                            {{ $application->pet->name ?? 'Hewan' }}
                        </h3>

                        <p>
                            {{ $application->shelter->name ?? 'Shelter' }}
                        </p>

                        <p>
                            Diajukan:
                            {{ $application->created_at->format('d M Y H:i') }}
                        </p>

                        <div class="status-badge status-{{ $application->status }}">
                            @switch($application->status)
                                @case('pending')
                                    Menunggu
                                    @break
                                @case('approved')
                                    Disetujui
                                    @break
                                @case('rejected')
                                    Ditolak
                                    @break
                                @case('cancelled')
                                    Dibatalkan
                                    @break
                            @endswitch
                        </div>

                        @if ($application->status === 'approved' && $application->pet)

                            @php
                                $payment = $application->payments
                                    ->where('service_type', 'adoption')
                                    ->first();
                            @endphp

                            @if ($application->pet->adoption_fee > 0 && $payment)

                                <div class="mt-3">
                                    <p class="text-sm font-semibold mb-2">
                                        Status Pembayaran:

                                        @if ($payment->status === 'verified')
                                            <span class="text-green-700">Berhasil diverifikasi</span>
                                        @elseif ($payment->status === 'rejected')
                                            <span class="text-red-600">Ditolak - Perlu unggah ulang</span>
                                        @else
                                            <span class="text-amber-700">Menunggu verifikasi</span>
                                        @endif
                                    </p>

                                    <a href="{{ route('payments.show', $payment) }}"
                                        class="btn-primary">
                                        @if ($payment->status === 'rejected')
                                            Unggah Ulang Bukti
                                        @elseif ($payment->status === 'verified')
                                            Lihat Pembayaran
                                        @else
                                            Bayar / Lihat Pembayaran
                                        @endif
                                    </a>
                                </div>

                            @elseif ($application->pet->adoption_fee == 0)

                                <p class="text-sm font-semibold text-green-700 mt-3">
                                    Adopsi gratis telah diselesaikan.
                                </p>

                            @endif

                        @endif

                        @php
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

                        @if ($canCancel)
                            <form
                                action="{{ route('adoptions.cancel', $application) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pengajuan adopsi ini?')"
                                class="mt-3"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-danger">
                                    Batalkan Pengajuan
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('pets.index') }}"
                           class="btn-primary">
                            Cari Hewan
                        </a>

                    </div>

                </div>

            @empty

                <div class="table-empty">
                    <div style="font-size:50px">🐾</div>

                    <h3>Belum ada pengajuan</h3>

                    <p>
                        Kamu belum mengajukan adopsi hewan.
                    </p>

                    <a href="{{ route('pets.index') }}"
                       class="btn-primary">
                        Cari Hewan
                    </a>
                </div>

            @endforelse

        </div>

        <div class="pagination">
            {{ $applications->links() }}
        </div>

    </div>
</section>

@endsection
