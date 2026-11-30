@extends('layouts.app')

@section('title', 'Dashboard Dokter')

@section('content')
<section class="section">
    <div class="container">

        <div class="management-header">
            <div>
                <span class="eyebrow">ADOPET VETERINARY</span>
                <h1>Dashboard Dokter</h1>
                <p>Selamat datang, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <div class="dashboard-icon">📅</div>
                <h3>Jadwal Pemeriksaan</h3>
                <p>Lihat jadwal pemeriksaan hewan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">🩺</div>
                <h3>Rekam Medis</h3>
                <p>Kelola catatan kesehatan hewan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">💉</div>
                <h3>Data Vaksinasi</h3>
                <p>Catat dan pantau vaksinasi hewan.</p>
            </div>

            <div class="dashboard-card">
                <div class="dashboard-icon">🐾</div>
                <h3>Data Hewan</h3>
                <p>Lihat informasi hewan yang ditangani.</p>
            </div>

        </div>

    </div>
</section>
@endsection
