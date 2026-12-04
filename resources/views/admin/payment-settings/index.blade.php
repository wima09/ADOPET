
@extends('layouts.app')

@section('title', 'Pengaturan Pembayaran - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="adopet-container max-w-3xl">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-[#3D5142]">
                Pengaturan Pembayaran
            </h1>
            <p class="mt-2 text-gray-600">
                Kelola barcode pembayaran yang akan ditampilkan kepada adopter.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="adopet-card rounded-2xl bg-white p-6 shadow-sm">

            <h2 class="mb-5 text-lg font-semibold text-[#3D5142]">
                Informasi Barcode
            </h2>

            @if ($setting->qr_code_path)
                <div class="mb-6 rounded-xl border border-gray-200 p-5 text-center">
                    <p class="mb-3 font-medium text-gray-700">
                        Barcode Saat Ini
                    </p>

                    <img
                        src="{{ Storage::disk('public')->url($setting->qr_code_path) }}"
                        alt="Barcode Pembayaran"
                        class="mx-auto max-h-72 rounded-lg object-contain"
                    >

                    <p class="mt-3 text-sm text-gray-500">
                        {{ $setting->payment_label }}
                    </p>
                </div>
            @else
                <div class="mb-6 rounded-xl border border-dashed border-gray-300 p-8 text-center">
                    <p class="text-gray-500">
                        Belum ada barcode pembayaran yang diunggah.
                    </p>
                </div>
            @endif

            <form
                action="{{ route('admin.payment-settings.update') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-gray-700">
                        Nama Metode Pembayaran
                    </label>

                    <input
                        type="text"
                        name="payment_label"
                        value="{{ old('payment_label', $setting->payment_label) }}"
                        placeholder="Contoh: DANA atau QRIS"
                        required
                        maxlength="50"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#6B8068] focus:outline-none"
                    >
                </div>

                <div class="mb-5">
                    <label class="mb-2 block font-medium text-gray-700">
                        Upload Barcode Baru
                    </label>

                    <input
                        type="file"
                        name="qr_code"
                        accept=".jpg,.jpeg,.png,.webp"
                        class="w-full rounded-lg border border-gray-300 p-3"
                    >

                    <p class="mt-2 text-sm text-gray-500">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti barcode.
                    </p>
                </div>

                <div class="mb-6">
                    <label class="flex items-center gap-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ $setting->is_active ? 'checked' : '' }}
                            class="h-5 w-5 rounded border-gray-300"
                        >

                        <span class="font-medium text-gray-700">
                            Aktifkan metode pembayaran ini
                        </span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="adopet-button w-full rounded-lg bg-[#526B55] px-5 py-3 font-semibold text-white hover:bg-[#405742]"
                >
                    Simpan Pengaturan
                </button>
            </form>

            @if ($setting->qr_code_path)
                <div class="mt-5 border-t border-gray-200 pt-5">
                    <form
                        action="{{ route('admin.payment-settings.destroy') }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus barcode pembayaran ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-lg border border-red-300 px-5 py-3 font-semibold text-red-600 hover:bg-red-50"
                        >
                            Hapus Barcode
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
