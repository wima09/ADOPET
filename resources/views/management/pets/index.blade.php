@extends('layouts.app')

@section('title', 'Manajemen Hewan')

@section('content')

<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET MANAGEMENT</span>
                <h1>Manajemen Hewan</h1>
                <p>Kelola data hewan yang tersedia untuk diadopsi.</p>
            </div>

            <a href="{{ route('management.pets.create') }}" class="btn-primary">
                + Tambah Hewan
            </a>
        </div>

        @if(session('success'))
            <div class="notice-box">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="notice-box" style="background:#fef2f2;border-color:#fecaca;color:#991b1b;">
                {{ session('error') }}
            </div>
        @endif
            
        @if($errors->any())
            <div class="notice-box">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="GET" class="management-search">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau ras hewan..."
            >

            <select name="status">
                <option value="">Semua status</option>
                <option value="tersedia" @selected(request('status') === 'tersedia')>
                    Tersedia
                </option>
                <option value="proses" @selected(request('status') === 'proses')>
                    Proses Adopsi
                </option>
                <option value="diadopsi" @selected(request('status') === 'diadopsi')>
                    Diadopsi
                </option>
            </select>

            <button class="btn-primary" type="submit">
                Cari
            </button>

            <a href="{{ route('management.pets.index') }}" class="btn-outline">
                Reset
            </a>

        </form>

        <div class="management-table-wrapper">

            <table class="management-table">

                <thead>
                    <tr>
                        <th>Hewan</th>
                        <th>Kategori</th>
                        <th>Gender</th>
                        <th>Umur</th>
                        <th>Harga Adopsi</th>
                        <th>Status</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Shelter</th>
                        @endif
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pets as $pet)

                        <tr>

                            <td>
                                <div class="table-pet">

                                    @if($pet->image)
                                        <img
                                            src="{{ filter_var($pet->image, FILTER_VALIDATE_URL) ? $pet->image : asset('storage/'.$pet->image) }}"
                                            alt="{{ $pet->name }}"
                                            onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'table-pet-placeholder',textContent:'🐾'}))"
                                        >
                                    @else
                                        <div class="table-pet-placeholder">🐾</div>
                                    @endif

                                    <div>
                                        <strong>{{ $pet->name }}</strong>
                                        <small>{{ $pet->breed ?? 'Ras tidak diketahui' }}</small>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $pet->category?->name ?? '-' }}</td>

                            <td>{{ ucfirst($pet->gender) }}</td>

                            <td>{{ $pet->age_months }} bulan</td>

                            <td>
                                <strong>
                                    {{ $pet->adoption_fee > 0
                                        ? 'Rp' . number_format($pet->adoption_fee, 0, ',', '.')
                                        : 'Gratis' }}
                                </strong>
                            </td>

                            <td>
                                <span class="status-badge status-{{ $pet->status }}">
                                    {{ ucfirst($pet->status) }}
                                </span>
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td>{{ $pet->shelter?->name ?? '-' }}</td>
                            @endif

                            <td>
                                <div class="table-actions">

                                    <a
                                        href="{{ route('management.pets.edit', $pet) }}"
                                        class="btn-small-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('management.pets.destroy', $pet) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus {{ $pet->name }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn-small-delete">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}" class="table-empty">
                                Belum ada data hewan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $pets->links() }}
        </div>

    </div>
</section>

@endsection
