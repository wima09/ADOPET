@extends('layouts.app')

@section('title', 'Dashboard Shelter')

@section('content')
<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET SHELTER</span>
                <h1>Dashboard Shelter</h1>
                <p>Selamat datang, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <div class="dashboard-icon">🐾</div>
                <h3>Data Hewan</h3>
                <p>Kelola hewan yang berada di shelter Anda.</p>
                <a href="{{ route('management.pets.index') }}"
                   class="btn-primary">
                    Kelola Hewan
                </a>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">📋</div>
                <h3>Pengajuan Adopsi</h3>
                <p>Kelola dan periksa pengajuan calon adopter.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">🏠</div>
                <h3>Profil Shelter</h3>
                <p>Informasi shelter dan kontak shelter Anda.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">📊</div>
                <h3>Statistik Adopsi</h3>
                <p>Lihat perkembangan adopsi hewan shelter Anda.</p>
            </div>

        </div>

    </div>
</section>
@endsection
