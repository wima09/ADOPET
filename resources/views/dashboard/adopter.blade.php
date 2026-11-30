@extends('layouts.app')

@section('title', 'Dashboard Adopter')

@section('content')
<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET ADOPTER</span>
                <h1>Dashboard Adopter</h1>
                <p>Selamat datang, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <div class="dashboard-grid">
            
        

            <div class="dashboard-card">
                <div class="dashboard-icon">🐶</div>
                <h3>Cari Hewan</h3>
                <p>Temukan hewan yang cocok untuk menjadi teman Anda.</p>
                <a href="{{ route('adoption') }}" class="btn-primary">
                    Cari Hewan
                </a>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">❤️</div>
                <h3>Favorit</h3>
                <p>Lihat hewan yang telah Anda simpan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">📋</div>
                <h3>Pengajuan Adopsi</h3>
                <p>Pantau status pengajuan adopsi Anda.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">🩺</div>
                <h3>Layanan Perawatan</h3>
                <p>Temukan layanan perawatan hewan.</p>
            </div>


            <div class="dashboard-card">

                <div class="dashboard-icon">📋</div>

                <h3>Pengajuan Saya</h3>

                <p>
                    Pantau status pengajuan adopsi, lihat keputusan shelter,
                    dan periksa riwayat pengajuan kamu.
                </p>

                <a href="{{ route('adoptions.my') }}" class="btn-primary">
                    Lihat Pengajuan
                </a>

            </div>

            
        </div>

    </div>
</section>
@endsection
