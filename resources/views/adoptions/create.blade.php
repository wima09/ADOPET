@extends('layouts.app')

@section('title', 'Form Pengajuan Adopsi')

@section('content')

<section class="section">
    <div class="container">

        <div class="form-page-header">

            <a href="{{ route('adoption') }}" class="back-link">
                ← Kembali ke daftar hewan
            </a>

            <span class="eyebrow">ADOPET ADOPTION</span>

            <h1>Form Pengajuan Adopsi</h1>

            <p>
                Isi informasi dengan benar untuk memulai proses
                adopsi hewan.
            </p>

        </div>

        @if(session('error'))
            <div class="notice-box">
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

        <div class="adoption-form-layout">

            <div class="adoption-pet-summary">

                @if($pet->image)

                    <img
                        src="{{ filter_var($pet->image, FILTER_VALIDATE_URL) ? $pet->image : asset('storage/'.$pet->image) }}"
                        alt="{{ $pet->name }}"
                        class="adoption-summary-image"
                    >

                @else

                    <div class="adoption-summary-placeholder">
                        🐾
                    </div>

                @endif

                <div class="adoption-summary-content">

                    <span class="eyebrow">
                        HEWAN YANG AKAN DIADOPSI
                    </span>

                    <h2>{{ $pet->name }}</h2>

                    <p>
                        {{ $pet->breed ?: 'Ras tidak diketahui' }}
                    </p>

                    <div class="adoption-summary-meta">
                        <span>{{ ucfirst($pet->gender) }}</span>
                        <span>{{ $pet->age_months }} bulan</span>
                        <span>{{ $pet->size }}</span>
                    </div>

                </div>

            </div>

            <div class="pet-form-card">

                <form
                    action="{{ route('adoptions.store', $pet) }}"
                    method="POST"
                >
                    @csrf

                    <h3>Informasi Calon Adopter</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Lengkap *</label>

                            <input
                                type="text"
                                name="full_name"
                                value="{{ old('full_name', auth()->user()->name) }}"
                                required
                                maxlength="150"
                            >
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon *</label>

                            <input
                                type="tel"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="08xxxxxxxxxx"
                                required
                                maxlength="30"
                            >
                        </div>

                        <div class="form-group form-full">
                            <label>Alamat *</label>

                            <textarea
                                name="address"
                                rows="3"
                                required
                            >{{ old('address') }}</textarea>
                        </div>

                        <div class="form-group form-full">
                            <label>Pekerjaan *</label>

                            <input
                                type="text"
                                name="occupation"
                                value="{{ old('occupation') }}"
                                required
                                maxlength="100"
                            >
                        </div>

                    </div>

                    <hr>

                    <h3>Komitmen Adopsi</h3>

                    <div class="form-grid">

                        <div class="form-group form-full">
                            <label>
                                Mengapa kamu ingin mengadopsi hewan ini? *
                            </label>

                            <textarea
                                name="reason"
                                rows="5"
                                required
                            >{{ old('reason') }}</textarea>
                        </div>

                        <div class="form-group form-full">
                            <label>
                                Bagaimana kondisi tempat tinggalmu? *
                            </label>

                            <textarea
                                name="housing_condition"
                                rows="5"
                                placeholder="Jelaskan tempat tinggal, ruang untuk hewan, dan lingkungan."
                                required
                            >{{ old('housing_condition') }}</textarea>
                        </div>

                        <div class="form-group form-full">
                            <label>
                                Apakah kamu pernah merawat hewan sebelumnya? *
                            </label>

                            <textarea
                                name="experience"
                                rows="5"
                                placeholder="Ceritakan pengalaman merawat hewan."
                                required
                            >{{ old('experience') }}</textarea>
                        </div>

                        <div class="form-group form-full">
                            <label>
                                Komitmen merawat hewan *
                            </label>

                            <textarea
                                name="commitment"
                                rows="5"
                                placeholder="Jelaskan komitmen kamu terhadap kesehatan, makanan, perawatan dan kesejahteraan hewan."
                                required
                            >{{ old('commitment') }}</textarea>
                        </div>

                    </div>

                    <div class="adoption-consent">

                        <p>
                            Dengan mengirim formulir ini, saya menyatakan
                            bahwa informasi yang saya berikan benar dan
                            bersedia bertanggung jawab atas perawatan
                            hewan apabila proses adopsi disetujui.
                        </p>

                    </div>

                    <div class="form-actions">

                        <a href="{{ route('adoption') }}"
                           class="btn-outline">
                            Batal
                        </a>

                        <button type="submit" class="btn-primary">
                            Kirim Pengajuan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</section>

@endsection
