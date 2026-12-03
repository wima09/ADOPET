@extends('layouts.app')

@section('title', 'Kelola Harga Grooming - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="max-w-6xl mx-auto px-4">

        <a href="{{ route('dashboard') }}"
            class="text-sm font-semibold text-[#2F5D3A] hover:underline">
            ← Kembali ke Dashboard
        </a>

        <div class="mt-6 mb-8">
            <h1 class="text-3xl font-bold text-[#2F5D3A]">
                Kelola Harga Grooming
            </h1>
            <p class="text-gray-600 mt-2">
                Atur jenis layanan Grooming dan harga yang ditawarkan Shelter.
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

        <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
            <h2 class="text-xl font-bold text-[#2F5D3A] mb-5">
                Tambah Layanan Grooming
            </h2>

            <form action="{{ route('shelter.grooming-services.store') }}"
                method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-semibold mb-2">Nama Layanan</label>
                    <input type="text" name="name" required
                        value="{{ old('name') }}"
                        placeholder="Contoh: Grooming bulu"
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">
                </div>

                <div>
                    <label class="block font-semibold mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                        placeholder="Deskripsi layanan Grooming"
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Harga (Rp)</label>
                    <input type="number" name="price" min="1" required
                        value="{{ old('price') }}"
                        placeholder="Contoh: 50000"
                        class="w-full rounded-lg border-gray-300 focus:border-[#2F5D3A] focus:ring-[#2F5D3A]">
                </div>

                <button type="submit"
                    class="rounded-lg bg-[#2F5D3A] px-6 py-3 font-semibold text-white hover:bg-green-800">
                    + Tambahkan Layanan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h2 class="text-xl font-bold text-[#2F5D3A] mb-5">
                Daftar Layanan Saya
            </h2>

            @forelse($services as $service)
                <div class="border border-gray-200 rounded-xl p-5 mb-4">
                    <form action="{{ route('shelter.grooming-services.update', $service) }}"
                        method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-sm font-semibold mb-1">Nama Layanan</label>
                            <input type="text" name="name" required
                                value="{{ $service->name }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                            <textarea name="description" rows="2"
                                class="w-full rounded-lg border-gray-300">{{ $service->description }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-1">Harga (Rp)</label>
                            <input type="number" name="price" min="1" required
                                value="{{ $service->price }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="flex items-center gap-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ $service->is_active ? 'checked' : '' }}>
                                <span class="text-sm">Layanan aktif dan dapat dipilih adopter</span>
                            </label>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <button type="submit"
                                class="rounded-lg bg-[#2F5D3A] px-5 py-2 text-white font-semibold">
                                Simpan Perubahan
                            </button>
                    </form>

                    <form action="{{ route('shelter.grooming-services.destroy', $service) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="rounded-lg bg-red-600 px-5 py-2 text-white font-semibold">
                            Hapus
                        </button>
                    </form>
                        </div>
                </div>
            @empty
                <div class="rounded-lg bg-gray-50 p-6 text-center text-gray-500">
                    Belum ada layanan Grooming. Silakan tambahkan layanan pertama.
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection