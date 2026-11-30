
@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">

            <a href="{{ route('management.categories.index') }}"
               class="back-link">
                ← Kembali ke kategori
            </a>

            <span class="eyebrow">ADOPET ADMIN</span>
            <h1>Tambah Kategori</h1>
            <p>Tambahkan kategori baru untuk mengelompokkan hewan.</p>

        </div>

        @if($errors->any())
            <div class="notice-box">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="pet-form-card">

            <form
                action="{{ route('management.categories.store') }}"
                method="POST"
            >
                @csrf

                <div class="form-group">

                    <label for="name">Nama Kategori *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Kucing"
                        maxlength="100"
                        required
                    >

                    <small>
                        Masukkan nama kategori hewan yang ingin ditambahkan.
                    </small>

                </div>

                <div class="form-actions">

                    <a href="{{ route('management.categories.index') }}"
                       class="btn-outline">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Simpan Kategori
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>

@endsection
