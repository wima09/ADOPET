
@extends('layouts.app')

@section('title', 'Booking Grooming - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="max-w-3xl mx-auto px-5">
        <a href="{{ url('/layanan') }}"
           class="text-sm font-semibold text-[#2F5D3A]">← Kembali</a>

        <div class="bg-white rounded-2xl shadow-sm p-7 mt-5">
            <h1 class="text-2xl font-bold text-[#2F5D3A]">Booking Grooming</h1>
            <p class="text-gray-600 mt-2 mb-6">Isi data berikut untuk mengajukan layanan grooming hewan.</p>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('grooming.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block font-semibold mb-2">Pilih Hewan</label>
                    <select name="pet_id" required class="w-full border rounded-lg p-3">
                        <option value="">-- Pilih Hewan --</option>
                        @foreach ($pets as $pet)
                            <option value="{{ $pet->id }}" @selected(old('pet_id') == $pet->id)>
                                {{ $pet->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Pilih Shelter</label>
                    <select name="shelter_id" required class="w-full border rounded-lg p-3">
                        <option value="">-- Pilih Shelter --</option>
                        @foreach ($shelters as $shelter)
                            <option value="{{ $shelter->id }}" @selected(old('shelter_id') == $shelter->id)>
                                {{ $shelter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Jenis Layanan</label>
                    <input type="text" name="service_name" value="{{ old('service_name') }}"
                           placeholder="Contoh: Mandi dan perawatan bulu"
                           required maxlength="150" class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Keterangan Tambahan</label>
                    <textarea name="description" rows="3" maxlength="2000"
                              class="w-full border rounded-lg p-3"
                              placeholder="Jelaskan kebutuhan perawatan hewan">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold mb-2">Tanggal Booking</label>
                        <input type="date" name="booking_date" min="{{ date('Y-m-d') }}"
                               value="{{ old('booking_date') }}" required class="w-full border rounded-lg p-3">
                    </div>
                    <div>
                        <label class="block font-semibold mb-2">Waktu Booking</label>
                        <input type="time" name="booking_time" value="{{ old('booking_time') }}"
                               required class="w-full border rounded-lg p-3">
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#2F5D3A] text-white font-semibold py-3 rounded-lg hover:bg-[#244A2E]">
                    Kirim Booking
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
