@extends('layouts.app')

@section('title', 'Edit Hewan')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">
            <a href="{{ route('management.pets.index') }}" class="back-link">
                ← Kembali ke data hewan
            </a>

            <span class="eyebrow">PET MANAGEMENT</span>
            <h1>Edit {{ $pet->name }}</h1>
            <p>Perbarui informasi hewan yang telah terdaftar.</p>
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
                action="{{ route('management.pets.update', $pet) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Hewan *</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $pet->name) }}"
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
                                    @selected(old('pet_category_id', $pet->pet_category_id) == $category->id)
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
                            value="{{ old('breed', $pet->breed) }}"
                        >
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin *</label>

                        <select name="gender" required>
                            <option value="jantan" @selected(old('gender', $pet->gender) === 'jantan')>
                                Jantan
                            </option>

                            <option value="betina" @selected(old('gender', $pet->gender) === 'betina')>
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
                            value="{{ old('age_months', $pet->age_months) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Ukuran *</label>

                        <select name="size" required>
                            <option value="Kecil" @selected(old('size', $pet->size) === 'Kecil')>
                                Kecil
                            </option>

                            <option value="Sedang" @selected(old('size', $pet->size) === 'Sedang')>
                                Sedang
                            </option>

                            <option value="Besar" @selected(old('size', $pet->size) === 'Besar')>
                                Besar
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status *</label>

                        <select name="status" required>
                            <option value="tersedia" @selected(old('status', $pet->status) === 'tersedia')>
                                Tersedia
                            </option>

                            <option value="proses" @selected(old('status', $pet->status) === 'proses')>
                                Proses Adopsi
                            </option>

                            <option value="diadopsi" @selected(old('status', $pet->status) === 'diadopsi')>
                                Diadopsi
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status Kesehatan *</label>

                        <input
                            type="text"
                            name="health_status"
                            value="{{ old('health_status', $pet->health_status) }}"
                            required
                        >
                    </div>

                    <div class="form-group form-full">
                        <label>Deskripsi *</label>

                        <textarea
                            name="description"
                            rows="5"
                            required
                        >{{ old('description', $pet->description) }}</textarea>
                    </div>

                    <div class="form-group form-full">

                        <label>Foto Saat Ini</label>

                        @if($pet->image)
                            <img
                                src="{{ filter_var($pet->image, FILTER_VALIDATE_URL) ? $pet->image : asset('storage/'.$pet->image) }}"
                                alt="{{ $pet->name }}"
                                class="preview-image"
                            >
                        @else
                            <p>Belum ada foto.</p>
                        @endif

                    </div>

                    <div class="form-group form-full">
                        <label>Ganti Foto</label>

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
                        Update Data
                    </button>
                </div>

            </form>

        </div>

    </div>
</section>

@endsection
