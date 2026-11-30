@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET ADMIN</span>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <div class="dashboard-icon">🐕</div>
                <h3>Kategori Hewan</h3>
                <p>Kelola kategori seperti kucing, anjing, kelinci dan lainnya.</p>

                <a href="{{ route('management.categories.index') }}"
                class="btn-primary">
                    Kelola Kategori
                </a>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">🐾</div>
                <h3>Manajemen Hewan</h3>
                <p>Kelola data hewan yang tersedia untuk diadopsi.</p>
                <a href="{{ route('management.pets.index') }}"
                   class="btn-primary">
                    Kelola Hewan
                </a>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">🏠</div>
                <h3>Manajemen Shelter</h3>
                <p>Kelola data shelter yang terdaftar di ADOPET.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">👥</div>
                <h3>Manajemen Pengguna</h3>
                <p>Kelola akun admin, adopter, shelter dan dokter.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">📊</div>
                <h3>Laporan</h3>
                <p>Lihat statistik dan laporan aktivitas adopsi.</p>
            </div>

        </div>

    </div>
</section>
@endsection
