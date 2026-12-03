@extends('layouts.app')

@section('title', 'Booking Grooming - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="max-w-3xl mx-auto px-5">

        <a href="{{ url('/layanan') }}"
           class="text-sm font-semibold text-[#2F5D3A] hover:underline">
            &larr; Kembali ke Layanan
        </a>

        <div class="mt-6 mb-8">
            <h1 class="text-3xl font-bold text-[#2F5D3A]">
                Booking Grooming
            </h1>
            <p class="mt-2 text-gray-600">
                Pilih Shelter dan layanan Grooming yang tersedia.
            </p>
        </div>

        @if(session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl bg-white p-6 shadow-sm">

            <form action="{{ route('grooming.store') }}"
                  method="POST"
                  class="space-y-5">

                @csrf

                <div>
                    <label class="mb-2 block font-semibold text-gray-700">
                        Pilih Hewan Peliharaan
                    </label>

                    <select name="pet_id" required
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">

                        <option value="">-- Pilih Hewan --</option>

                        @foreach($pets as $pet)
                            <option value="{{ $pet->id }}"
                                {{ old('pet_id') == $pet->id ? 'selected' : '' }}>
                                {{ $pet->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-700">
                        Pilih Shelter
                    </label>

                    <select name="shelter_id"
                        id="shelter_id"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">

                        <option value="">-- Pilih Shelter --</option>

                        @foreach($shelters as $shelter)
                            <option value="{{ $shelter->id }}"
                                {{ old('shelter_id') == $shelter->id ? 'selected' : '' }}>
                                {{ $shelter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-700">
                        Pilih Layanan Grooming
                    </label>

                    <select name="grooming_service_id"
                        id="grooming_service_id"
                        required
                        disabled
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">

                        <option value="">-- Pilih Shelter Terlebih Dahulu --</option>
                    </select>

                    <p id="service_description"
                       class="mt-2 text-sm text-gray-500"></p>
                </div>

                <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                    <p class="text-sm font-semibold text-gray-600">
                        Harga Layanan
                    </p>

                    <p id="service_price"
                       class="mt-1 text-2xl font-bold text-[#2F5D3A]">
                        Rp0
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Harga ditentukan oleh Shelter dan ditampilkan otomatis.
                    </p>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-700">
                        Catatan Tambahan
                    </label>

                    <textarea name="description"
                        rows="3"
                        placeholder="Contoh: Mohon perhatikan kondisi hewan..."
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-700">
                        Tanggal Booking
                    </label>

                    <input type="date"
                        name="booking_date"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('booking_date') }}"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">
                </div>

                <div>
                    <label class="mb-2 block font-semibold text-gray-700">
                        Waktu Booking
                    </label>

                    <input type="time"
                        name="booking_time"
                        value="{{ old('booking_time') }}"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">
                </div>

                <button type="submit"
                    class="w-full rounded-lg bg-[#2F5D3A] px-6 py-3 font-semibold text-white transition hover:bg-green-800">
                    Kirim Booking Grooming
                </button>

            </form>
        </div>
    </div>
</div>

<script>
    const groomingShelters = {{ Illuminate\Support\Js::from($groomingShelterData) }};

    const shelterSelect = document.getElementById('shelter_id');
    const serviceSelect = document.getElementById('grooming_service_id');
    const priceDisplay = document.getElementById('service_price');
    const descriptionDisplay = document.getElementById('service_description');

    function formatRupiah(price) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(price);
    }

    function loadServices(shelterId, selectedServiceId = '') {
        serviceSelect.innerHTML = '';

        const shelter = groomingShelters.find(
            item => String(item.id) === String(shelterId)
        );

        if (!shelter) {
            serviceSelect.disabled = true;
            serviceSelect.add(
                new Option('-- Pilih Shelter Terlebih Dahulu --', '')
            );

            priceDisplay.textContent = 'Rp0';
            descriptionDisplay.textContent = '';
            return;
        }

        if (!shelter.services.length) {
            serviceSelect.disabled = true;
            serviceSelect.add(
                new Option('-- Belum Ada Layanan Aktif --', '')
            );

            priceDisplay.textContent = 'Rp0';
            descriptionDisplay.textContent =
                'Shelter ini belum menyediakan layanan Grooming.';
            return;
        }

        serviceSelect.disabled = false;

        serviceSelect.add(
            new Option('-- Pilih Layanan Grooming --', '')
        );

        shelter.services.forEach(service => {
            const option = new Option(
                service.name + ' - ' + formatRupiah(service.price),
                service.id
            );

            serviceSelect.add(option);
        });

        if (selectedServiceId) {
            serviceSelect.value = selectedServiceId;
        }

        updateServiceDetails();
    }

    function updateServiceDetails() {
        const shelter = groomingShelters.find(
            item => String(item.id) === String(shelterSelect.value)
        );

        const service = shelter?.services.find(
            item => String(item.id) === String(serviceSelect.value)
        );

        if (!service) {
            priceDisplay.textContent = 'Rp0';
            descriptionDisplay.textContent = '';
            return;
        }

        priceDisplay.textContent = formatRupiah(service.price);
        descriptionDisplay.textContent = service.description || '';
    }

    shelterSelect.addEventListener('change', function () {
        loadServices(this.value);
    });

    serviceSelect.addEventListener('change', updateServiceDetails);

    // Pulihkan pilihan setelah validasi gagal
    loadServices(
        shelterSelect.value,
        @json(old('grooming_service_id'))
    );
</script>
@endsection
