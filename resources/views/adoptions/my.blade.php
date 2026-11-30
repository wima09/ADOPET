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
