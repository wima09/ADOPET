@extends('layouts.app')

@section('title', 'Pengajuan Adopsi Shelter')

@section('content')

<section class="section">
    <div class="container">

        <div class="management-header">

            <div>
                <span class="eyebrow">ADOPET SHELTER</span>

                <h1>Pengajuan Adopsi</h1>

                <p>
                    @if($shelter)
                        Kelola pengajuan adopsi di {{ $shelter->name }}.
                    @else
                        Pantau seluruh pengajuan adopsi di ADOPET.
                    @endif
                </p>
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

        <form
            action="{{ route('shelter.adoptions.index') }}"
            method="GET"
            class="management-search"
        >

            <select name="status">

                <option value="">Semua Status</option>

                <option value="pending"
                    @selected(request('status') === 'pending')>
                    Menunggu
                </option>

                <option value="approved"
                    @selected(request('status') === 'approved')>
                    Disetujui
                </option>

                <option value="rejected"
                    @selected(request('status') === 'rejected')>
                    Ditolak
                </option>

                <option value="cancelled"
                    @selected(request('status') === 'cancelled')>
                    Dibatalkan
                </option>

            </select>

            <button type="submit" class="btn-primary">
                Filter
            </button>

            <a href="{{ route('shelter.adoptions.index') }}"
               class="btn-outline">
                Reset
            </a>

        </form>

        <div class="management-table-wrapper">

            <table class="management-table">

                <thead>
                    <tr>
                        <th>Adopter</th>
                        <th>Hewan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($applications as $application)

                        <tr>

                            <td>
                                <strong>
                                    {{ $application->full_name }}
                                </strong>

                                <small>
                                    {{ $application->phone }}
                                </small>
                            </td>

                            <td>
                                {{ $application->pet->name ?? 'Hewan' }}
                            </td>

                            <td>
                                {{ $application->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $application->status }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>

                            <td>

                                <a
                                    href="{{ route('shelter.adoptions.show', $application) }}"
                                    class="btn-small-edit"
                                >
                                    Periksa
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="table-empty">
                                Belum ada pengajuan adopsi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $applications->links() }}
        </div>

    </div>
</section>

@endsection