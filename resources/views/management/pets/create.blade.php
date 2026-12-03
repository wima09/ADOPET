
@extends('layouts.app')

@section('title', 'Tambah Hewan')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">
            <a href="{{ route('management.pets.index') }}" class="back-link">
                ← Kembali ke data hewan
            </a>

            <span class="eyebrow">PET MANAGEMENT</span>
            <h1>Tambah Hewan</h1>
            <p>Masukkan informasi hewan baru yang akan didaftarkan.</p>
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
                action="{{ route('management.pets.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="form-grid">

                    @if(auth()->user()->role === 'admin')
                        <div class="form-group form-full">
                            <label>Shelter *</label>

                            <select name="shelter_id" required>
                                <option value="">Pilih shelter</option>

                                @foreach($shelters as $shelter)
                                    <option
                                        value="{{ $shelter->id }}"
                                        @selected(old('shelter_id') == $shelter->id)
                                    >
                                        {{ $shelter->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="form-group">
                        <label>Nama Hewan *</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Milo"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Kategori *</label>

                        <select name="pet_category_id" required>
                            <option value="">Pilih kategori</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('pet_category_id') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Ras</label>
                        <input
                            type="text"
                            name="breed"
                            value="{{ old('breed') }}"
                            placeholder="Contoh: Persia"
                        >
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin *</label>

                        <select name="gender" required>
                            <option value="">Pilih gender</option>
                            <option value="jantan" @selected(old('gender') === 'jantan')>
                                Jantan
                            </option>
                            <option value="betina" @selected(old('gender') === 'betina')>
                                Betina
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Umur (bulan) *</label>

                        <input
                            type="number"
                            name="age_months"
                            min="0"
                            max="300"
                            value="{{ old('age_months') }}"
                            placeholder="Contoh: 12"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Ukuran *</label>

                        <select name="size" required>
                            <option value="">Pilih ukuran</option>
                            <option value="Kecil" @selected(old('size') === 'Kecil')>
                                Kecil
                            </option>
                            <option value="Sedang" @selected(old('size') === 'Sedang')>
                                Sedang
                            </option>
                            <option value="Besar" @selected(old('size') === 'Besar')>
                                Besar
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status *</label>

                        <select name="status" required>
                            <option value="tersedia" @selected(old('status', 'tersedia') === 'tersedia')>
                                Tersedia
                            </option>
                            <option value="proses_adopsi" @selected(old('status') === 'proses_adopsi')>
                                Proses Adopsi
                            </option>
                            <option value="diadopsi" @selected(old('status') === 'diadopsi')>
                                Diadopsi
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Biaya Adopsi (Rp) *</label>

                        <input
                            type="number"
                            name="adoption_fee"
                            min="0"
                            step="1000"
                            value="{{ old('adoption_fee', 0) }}"
                            placeholder="Contoh: 150000"
                            required
                        >

                        <small>Isi 0 jika hewan tidak dikenakan biaya adopsi.</small>
                    </div>

                    <div class="form-group">
                        <label>Status Kesehatan *</label>

                        <input
                            type="text"
                            name="health_status"
                            value="{{ old('health_status', 'Sehat') }}"
                            placeholder="Contoh: Sehat, sudah vaksin"
                            required
                        >
                    </div>

                    <div class="form-group form-full">
                        <label>Deskripsi *</label>

                        <textarea
                            name="description"
                            rows="5"
                            placeholder="Ceritakan karakter, kondisi, dan informasi hewan..."
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group form-full">
                        <label>Foto Hewan</label>

                        <input
                            type="file"
                            name="image"
                            accept="image/png,image/jpeg,image/webp"
                        >

                        <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="{{ route('management.pets.index') }}" class="btn-outline">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Simpan Hewan
                    </button>
                </div>

            </form>

        </div>

    </div>
</section>

@endsection
