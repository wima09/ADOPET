@extends('layouts.app')

@section('title', 'Konsultasi')

@section('content')

@php
$isDoctor = auth()->user()->role === 'doctor';

$statusLabels = [
'pending' => 'Menunggu',
'approved' => 'Disetujui',
'rejected' => 'Ditolak',
'completed' => 'Selesai',
'cancelled' => 'Dibatalkan',
];
@endphp

<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                @if ($isDoctor)
                    <a href="{{ route('dashboard') }}" class="back-link">
                        &larr; Kembali ke Dashboard
                    </a>
                @endif

                <span class="eyebrow">{{ $isDoctor ? 'ADOPET DOKTER' : 'ADOPET ADMIN' }}</span>

                <h1>{{ $isDoctor ? 'Konsultasi Masuk' : 'Seluruh Konsultasi' }}</h1>

                <p>
                    @if ($isDoctor)
                    Tinjau permintaan konsultasi dari adopter dan atur statusnya.
                    @else
                    Pantau seluruh permintaan konsultasi di ADOPET.
                    @endif
                </p>
            </div>
        </div>

        @if (session('success'))
        <div class="notice-box">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="notice-box">
            {{ session('error') }}
        </div>
        @endif

        <form
            action="{{ route('consultations.index') }}"
            method="GET"
            class="management-search">
            <select name="status">
                <option value="">Semua Status</option>

                @foreach ($statusLabels as $value => $label)
                <option value="{{ $value }}" @selected(request('status')===$value)>
                    {{ $label }}
                </option>
                @endforeach
            </select>

            <button type="submit" class="btn-primary">
                Filter
            </button>

            <a href="{{ route('consultations.index') }}" class="btn-outline">
                Reset
            </a>
        </form>

        <div class="management-table-wrapper">
            <table class="management-table">

                <thead>
                    <tr>
                        <th>Jadwal</th>
                        <th>Hewan</th>
                        <th>Pemilik</th>
                        @unless ($isDoctor)
                        <th>Dokter</th>
                        @endunless
                        <th>Keluhan</th>
                        <th>Status</th>
                        @if ($isDoctor)
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($consultations as $consultation)
                    <tr>
                        <td>
                            <strong>{{ $consultation->consultation_date->format('d M Y') }}</strong>
                            <small>{{ substr($consultation->consultation_time, 0, 5) }}</small>
                        </td>

                        <td>
                            @if ($consultation->pet)
                                <strong>{{ $consultation->pet->name }}</strong>

                                <small>
                                    Jenis: {{ $consultation->pet->category->name ?? 'Tidak diketahui' }}
                                </small>

                                <small>ADOPET</small>

                            @elseif ($consultation->externalPet)
                                <strong>
                                    {{ $consultation->externalPet->pet_name ?? 'Tanpa nama' }}
                                </strong>

                                <small>
                                    Jenis: {{ $consultation->externalPet->pet_type }}
                                </small>

                                <small>EXTERNAL</small>

                            @else
                                <strong>Hewan tidak tersedia</strong>
                            @endif
                        </td>

                        <td>{{ $consultation->user->name ?? '-' }}</td>

                        @unless ($isDoctor)
                        <td>{{ $consultation->doctor->name ?? '-' }}</td>
                        @endunless

                        <td>{{ \Illuminate\Support\Str::limit($consultation->reason, 70) }}</td>

                        <td>
                            <span class="status-badge status-{{ $consultation->status }}">
                                {{ $statusLabels[$consultation->status] ?? ucfirst($consultation->status) }}
                            </span>
                        </td>

                        @if ($isDoctor)
                        <td>
                            @if ($consultation->status === 'pending')
                            <form
                                action="{{ route('consultations.status', $consultation) }}"
                                method="POST"
                                style="display: flex; gap: 8px; flex-wrap: wrap;">
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    name="decision"
                                    value="approved"
                                    class="btn-approve">
                                    Setujui
                                </button>

                                <button
                                    type="submit"
                                    name="decision"
                                    value="rejected"
                                    class="btn-reject"
                                    onclick="return confirm('Tolak konsultasi ini?')">
                                    Tolak
                                </button>
                            </form>
                            @elseif ($consultation->status === 'approved')
                            <form
                                action="{{ route('consultations.status', $consultation) }}"
                                method="POST">
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    name="decision"
                                    value="completed"
                                    class="btn-small-edit">
                                    Tandai Selesai
                                </button>
                            </form>
                            @else
                            <small>-</small>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="table-empty">
                            Belum ada permintaan konsultasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="pagination">
            {{ $consultations->links() }}
        </div>

    </div>
</section>

@endsection