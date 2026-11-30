
@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">

            <a href="{{ route('management.categories.index') }}"
               class="back-link">
                ← Kembali ke kategori
            </a>

            <span class="eyebrow">ADOPET ADMIN</span>
            <h1>Edit Kategori</h1>
            <p>Perbarui nama kategori hewan.</p>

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
                action="{{ route('management.categories.update', $category) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                <div class="form-group">

                    <label for="name">Nama Kategori *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        maxlength="100"
                        required
                    >

                </div>

                <div class="form-actions">

                    <a href="{{ route('management.categories.index') }}"
                       class="btn-outline">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Update Kategori
                    </button>

                </div>

            </form>

        </div>

    </div>
</section>

@endsection
