
@extends('layouts.app')

@section('title', 'Ajukan Konsultasi')

@section('content')

@php
    $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    $schedules = $doctors->mapWithKeys(function ($doctor) use ($dayNames) {
        return [
            $doctor->id => $doctor->doctorAvailabilities->map(function ($availability) use ($dayNames) {
                return [
                    'service_type' => $availability->service_type,
                    'schedule' => $dayNames[$availability->day_of_week]
                        . ' ' . substr($availability->start_time, 0, 5)
                        . '-' . substr($availability->end_time, 0, 5),
                ];
            })->values()->all(),
        ];
    });
@endphp

<section class="section">
    <div class="container">

        <div class="form-page-header">
            <a href="{{ route('dashboard') }}" class="back-link">
                &larr; Kembali ke Dashboard
            </a>

            <h1>Ajukan Konsultasi</h1>
            <p>
                Konsultasikan kondisi dan kebutuhan kesehatan hewan
                kesayanganmu dengan dokter hewan ADOPET.
            </p>
        </div>

        <div class="pet-form-card">
            <form action="{{ route('consultations.store') }}" method="POST">
                @csrf

                {{-- SUMBER HEWAN --}}
                <div class="form-grid">

                    <div class="form-group form-full">
                        <label for="pet_source">Sumber Hewan *</label>

                        <select name="pet_source" id="pet_source" required>
                            <option value="">-- Pilih Sumber Hewan --</option>

                            <option value="adopet"
                                {{ old('pet_source', 'adopet') == 'adopet' ? 'selected' : '' }}>
                                ADOPET (Hewan yang Sudah Diadopsi)
                            </option>

                            <option value="external"
                                {{ old('pet_source') == 'external' ? 'selected' : '' }}>
                                Dari Luar ADOPET (Hewan Pribadi)
                            </option>
                        </select>

                        @error('pet_source')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- HEWAN DARI ADOPET --}}
                    <div class="form-group form-full" id="registered-pet-group">
                        <label for="pet_id">Pilih Hewan ADOPET *</label>

                        <select name="pet_id" id="pet_id">
                            <option value="">-- Pilih Hewan --</option>

                            @forelse ($pets as $pet)
                                <option value="{{ $pet->id }}"
                                    {{ old('pet_id') == $pet->id ? 'selected' : '' }}>
                                    {{ $pet->name }}
                                    - {{ $pet->breed ?: 'Ras tidak diketahui' }}
                                </option>
                            @empty
                                <option value="" disabled>
                                    Belum ada hewan yang diadopsi
                                </option>
                            @endforelse
                        </select>

                        @error('pet_id')
                            <small>{{ $message }}</small>
                        @enderror

                        @if ($pets->isEmpty())
                            <small>
                                Akun kamu belum memiliki hewan ADOPET yang sudah diadopsi.
                            </small>
                        @endif
                    </div>

                    {{-- HEWAN DARI LUAR ADOPET --}}
                    <div class="form-group form-full"
                        id="external-pet-group"
                        style="display: none;">

                        <label for="pet_type">Jenis Hewan *</label>

                        <input
                            type="text"
                            name="pet_type"
                            id="pet_type"
                            value="{{ old('pet_type') }}"
                            placeholder="Contoh: Kucing, Anjing, Kelinci"
                        >

                        @error('pet_type')
                            <small>{{ $message }}</small>
                        @enderror

                        <label for="pet_name">Nama Hewan (Opsional)</label>

                        <input
                            type="text"
                            name="pet_name"
                            id="pet_name"
                            value="{{ old('pet_name') }}"
                            placeholder="Masukkan nama hewan"
                        >

                        @error('pet_name')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                {{-- JENIS LAYANAN --}}
                <div class="form-group form-full">
                    <label for="service_type">Pilih Layanan *</label>

                    <select name="service_type" id="service_type" required>
                        <option value="consultation"
                            {{ old('service_type', 'consultation') === 'consultation' ? 'selected' : '' }}>
                            Konsultasi
                        </option>

                        <option value="vaccination"
                            {{ old('service_type') === 'vaccination' ? 'selected' : '' }}>
                            Vaksinasi
                        </option>

                        <option value="health_check"
                            {{ old('service_type') === 'health_check' ? 'selected' : '' }}>
                            Cek Kesehatan
                        </option>
                    </select>

                    @error('service_type')
                        <small>{{ $message }}</small>
                    @enderror
                </div>

                {{-- DOKTER, TANGGAL, JAM, DAN ALASAN --}}
                <div class="form-grid">

                    <div class="form-group form-full">
                        <label for="doctor_id">Pilih Dokter *</label>

                        <select name="doctor_id" id="doctor_id" required>
                            <option value="">-- Pilih Dokter --</option>
                        </select>

                        <small id="doctor_schedule"></small>

                        @error('doctor_id')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="consultation_date">Tanggal Konsultasi *</label>

                        <input
                            type="date"
                            name="consultation_date"
                            id="consultation_date"
                            value="{{ old('consultation_date') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >

                        @error('consultation_date')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="consultation_time">Jam Konsultasi *</label>

                        <select
                            name="consultation_time"
                            id="consultation_time"
                            data-old="{{ old('consultation_time') }}"
                            disabled
                            required
                        >
                            <option value="">-- Pilih Jam --</option>
                        </select>

                        <small id="slot_hint"></small>

                        @error('consultation_time')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label for="reason">Alasan Konsultasi *</label>

                        <textarea
                            name="reason"
                            id="reason"
                            rows="5"
                            maxlength="2000"
                            placeholder="Jelaskan kondisi atau keluhan hewan..."
                            required
                        >{{ old('reason') }}</textarea>

                        @error('reason')
                            <small>{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="adoption-consent">
                    <p>
                        Permintaan konsultasi akan dikirim kepada dokter
                        untuk ditinjau. Jadwal belum dianggap disetujui
                        sebelum mendapatkan konfirmasi.
                    </p>
                </div>

                <div class="form-actions">
                    <a href="{{ route('dashboard') }}" class="btn-outline">
                        Batal
                    </a>

                    <button type="submit" class="btn-primary">
                        Kirim Permintaan
                    </button>
                </div>

            </form>
        </div>

    </div>
</section>

<script>
(function () {
    // =====================================
    // ELEMEN SUMBER HEWAN
    // =====================================

    var petSource = document.getElementById('pet_source');
    var registeredPetGroup = document.getElementById('registered-pet-group');
    var externalPetGroup = document.getElementById('external-pet-group');

    var petId = document.getElementById('pet_id');
    var petType = document.getElementById('pet_type');
    var petName = document.getElementById('pet_name');

    function updatePetSource() {
        var isExternal = petSource.value === 'external';

        registeredPetGroup.style.display = isExternal ? 'none' : 'block';
        externalPetGroup.style.display = isExternal ? 'block' : 'none';

        petId.required = !isExternal;
        petId.disabled = isExternal;

        petType.required = isExternal;
        petType.disabled = !isExternal;

        petName.disabled = !isExternal;
    }

    petSource.addEventListener('change', updatePetSource);

    // Jalankan saat halaman pertama kali dibuka
    updatePetSource();


    // =====================================
    // ELEMEN JADWAL DOKTER
    // =====================================

    var serviceType = document.getElementById('service_type');
    var doctor = document.getElementById('doctor_id');
    var date = document.getElementById('consultation_date');
    var time = document.getElementById('consultation_time');

    var hint = document.getElementById('slot_hint');
    var scheduleInfo = document.getElementById('doctor_schedule');

    var oldTime = time.dataset.old || '';
    var oldDoctor = @json(old('doctor_id'));

    var slotsUrl = @json(route('consultations.slots'));
    var schedules = @json($schedules);

    var doctors = @json($doctors->map(function ($doctor) {
        return [
            'id' => $doctor->id,
            'name' => $doctor->name,
        ];
    })->values());


    // =====================================
    // MENAMPILKAN DOKTER
    // =====================================

    function updateDoctors() {
        var previousDoctor = doctor.value || String(oldDoctor || '');

        doctor.innerHTML = '<option value="">-- Pilih Dokter --</option>';

        doctors.forEach(function (item) {
            var doctorSchedules = schedules[item.id] || [];

            var hasService = doctorSchedules.some(function (schedule) {
                return schedule.service_type === serviceType.value;
            });

            if (hasService) {
                var option = document.createElement('option');

                option.value = item.id;
                option.textContent = item.name;

                if (String(item.id) === String(previousDoctor)) {
                    option.selected = true;
                }

                doctor.appendChild(option);
            }
        });

        showSchedule();
    }


    // =====================================
    // MENAMPILKAN JADWAL PRAKTIK
    // =====================================

    function showSchedule() {
        var list = schedules[doctor.value] || [];

        list = list.filter(function (item) {
            return item.service_type === serviceType.value;
        });

        if (!doctor.value) {
            scheduleInfo.textContent = '';
        } else if (list.length === 0) {
            scheduleInfo.textContent =
                'Dokter ini belum memiliki jadwal untuk layanan tersebut.';
        } else {
            var scheduleNames = list.map(function (item) {
                return item.schedule;
            });

            scheduleInfo.textContent =
                'Jadwal praktik: ' + scheduleNames.join(', ');
        }
    }


    // =====================================
    // MEMUAT JAM KONSULTASI
    // =====================================

    function resetTime() {
        time.innerHTML = '<option value="">-- Pilih Jam --</option>';
        time.disabled = true;
    }

    function loadSlots() {
        showSchedule();
        resetTime();

        if (!doctor.value || !date.value) {
            hint.textContent =
                'Pilih dokter dan tanggal untuk melihat jam yang tersedia.';
            return;
        }

        hint.textContent = 'Memuat jadwal...';

        var url = slotsUrl
            + '?doctor_id=' + encodeURIComponent(doctor.value)
            + '&date=' + encodeURIComponent(date.value)
            + '&service_type=' + encodeURIComponent(serviceType.value);

        fetch(url, {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Gagal memuat');
            }

            return response.json();
        })
        .then(function (data) {
            if (data.slots.length === 0) {
                hint.textContent =
                    'Tidak ada jam tersedia pada tanggal tersebut. Coba tanggal lain.';
                return;
            }

            data.slots.forEach(function (slot) {
                var option = document.createElement('option');

                option.value = slot;
                option.textContent = slot;

                if (slot === oldTime) {
                    option.selected = true;
                }

                time.appendChild(option);
            });

            time.disabled = false;

            hint.textContent = data.slots.length + ' jam tersedia.';
        })
        .catch(function () {
            hint.textContent = 'Gagal memuat jadwal. Coba lagi.';
        });
    }


    // =====================================
    // EVENT LISTENER
    // =====================================

    serviceType.addEventListener('change', function () {
        oldDoctor = '';
        oldTime = '';

        updateDoctors();
        loadSlots();
    });

    doctor.addEventListener('change', function () {
        oldTime = '';
        loadSlots();
    });

    date.addEventListener('change', function () {
        oldTime = '';
        loadSlots();
    });


    // =====================================
    // INISIALISASI HALAMAN
    // =====================================

    updateDoctors();
    loadSlots();

})();
</script>

@endsection
