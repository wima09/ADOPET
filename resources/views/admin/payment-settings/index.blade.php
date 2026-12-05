@extends('layouts.app')

@section('title', 'Pengaturan Pembayaran - ADOPET')

@section('content')
<div class="min-h-screen bg-[#F8F0E0] py-10">
    <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#375557]">
                Pengaturan Pembayaran
            </h1>
            <p class="mt-2 text-gray-600">
                Kelola metode dan barcode pembayaran yang ditampilkan kepada adopter.
            </p>
        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="mb-2 font-semibold">Terjadi kesalahan:</p>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-5">

            {{-- KOLOM FORM PENGATURAN --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm lg:col-span-3">

                <div class="mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-xl font-bold text-[#375557]">
                        Informasi Metode Pembayaran
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Atur nama metode dan unggah barcode pembayaran.
                    </p>
                </div>

                {{-- FORM UPDATE --}}
                <form
                    action="{{ route('admin.payment-settings.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    {{-- NAMA METODE --}}
                    <div class="mb-6">
                        <label for="payment_label" class="mb-2 block text-sm font-semibold text-gray-700">
                            Nama Metode Pembayaran
                        </label>

                        <input
                            type="text"
                            id="payment_label"
                            name="payment_label"
                            value="{{ old('payment_label', $setting->payment_label) }}"
                            placeholder="Contoh: DANA atau QRIS"
                            required
                            maxlength="50"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-gray-700 outline-none transition focus:border-[#008088] focus:ring-2 focus:ring-[#008088]/20"
                        >

                        @error('payment_label')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- UPLOAD BARCODE --}}
                    <div class="mb-6">
                        <label for="qr_code" class="mb-2 block text-sm font-semibold text-gray-700">
                            Upload Barcode Baru
                        </label>

                        <input
                            type="file"
                            id="qr_code"
                            name="qr_code"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 p-3 text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#008088] file:px-4 file:py-2 file:font-semibold file:text-white hover:file:bg-[#006b72]"
                        >

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti barcode saat ini.
                        </p>

                        @error('qr_code')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- STATUS AKTIF --}}
                    <div class="mb-7 rounded-xl bg-[#F8F0E0] p-4">
                        <label for="is_active" class="flex cursor-pointer items-center gap-3">
                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                {{ old('is_active', $setting->is_active) ? 'checked' : '' }}
                                class="h-5 w-5 rounded border-gray-300 text-[#008088] focus:ring-[#008088]"
                            >

                            <span>
                                <span class="block font-semibold text-[#375557]">
                                    Aktifkan metode pembayaran
                                </span>
                                <span class="mt-1 block text-xs text-gray-500">
                                    Metode pembayaran dapat digunakan oleh adopter jika diaktifkan.
                                </span>
                            </span>
                        </label>
                    </div>

                    {{-- TOMBOL SIMPAN --}}
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#008088] px-5 py-3 font-bold text-white shadow-sm transition hover:bg-[#006b72] focus:outline-none focus:ring-2 focus:ring-[#008088] focus:ring-offset-2"
                    >
                        Simpan Pengaturan
                    </button>
                </form>
            </div>

            {{-- KOLOM PREVIEW BARCODE --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm lg:col-span-2">

                <div class="mb-5 border-b border-gray-100 pb-4">
                    <h2 class="text-xl font-bold text-[#375557]">
                        Preview Barcode
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Tampilan barcode pembayaran saat ini.
                    </p>
                </div>

                @if ($setting->qr_code_path)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <span class="text-sm font-semibold text-gray-600">
                                Barcode Saat Ini
                            </span>

                            @if ($setting->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-600">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>

                        <div class="flex min-h-64 items-center justify-center rounded-lg bg-white p-4">
                            <img
                                src="{{ Storage::disk('public')->url($setting->qr_code_path) }}"
                                alt="Barcode Pembayaran"
                                class="max-h-72 max-w-full rounded-lg object-contain"
                            >
                        </div>

                        <div class="mt-4 text-center">
                            <p class="font-bold text-[#375557]">
                                {{ $setting->payment_label }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                Barcode pembayaran ADOPET
                            </p>
                        </div>
                    </div>
                @else
                    <div class="flex min-h-72 flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center">
                        <div class="mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-[#F8F0E0]">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-8 w-8 text-[#008088]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3 7h4m-4 0v4m0-4l5 5m13-5h-4m4 0v4m0-4l-5 5M3 17h4m-4 0v-4m0 4l5-5m13 5h-4m4 0v-4m0 4l-5-5"
                                />
                            </svg>
                        </div>

                        <p class="font-semibold text-gray-700">
                            Belum Ada Barcode
                        </p>
                        <p class="mt-2 text-sm text-gray-500">
                            Silakan unggah barcode pembayaran melalui formulir di sebelah kiri.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- FORM HAPUS BARCODE: TERPISAH DARI FORM UPDATE --}}
        @if ($setting->qr_code_path)
            <div class="mt-6 rounded-2xl border border-red-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="font-bold text-red-600">
                            Hapus Barcode Pembayaran
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Barcode yang dihapus tidak lagi ditampilkan kepada adopter.
                        </p>
                    </div>

                    <form
                        action="{{ route('admin.payment-settings.destroy') }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus barcode pembayaran ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-red-300 px-6 py-3 font-bold text-red-600 transition hover:bg-red-50 sm:w-auto"
                        >
                            Hapus Barcode
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
