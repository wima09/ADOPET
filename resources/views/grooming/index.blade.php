
@extends('layouts.app')

@section('title', 'Booking Grooming - ADOPET')

@section('content')
@php
    $isAdmin = Auth::user()->role === 'admin';

    $priceRoute = 'shelter.grooming.price';

    $statusRoute = $isAdmin
        ? 'admin.grooming.status'
        : 'shelter.grooming.status';

    $cancelRoute = $isAdmin
        ? 'admin.grooming.cancel'
        : 'shelter.grooming.status';
@endphp

<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="max-w-6xl mx-auto px-5">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[#2F5D3A]">
                Booking Grooming
            </h1>

            <p class="text-gray-600 mt-2">
                {{ $isAdmin
                    ? 'Pantau dan kelola seluruh booking Grooming dari semua Shelter.'
                    : 'Pantau dan kelola booking Grooming dari Shelter Anda.' }}
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-5">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @forelse ($requests as $item)
            @php
                $hasActivePayment = $item->payments
                    ->whereIn('status', ['pending', 'verified'])
                    ->isNotEmpty();

                $hasVerifiedPayment = $item->payments
                    ->where('status', 'verified')
                    ->isNotEmpty();

                $hasPaymentHistory = $item->payments->isNotEmpty();
            @endphp

            <div class="bg-white rounded-2xl shadow-sm p-6 mb-5">

                <div class="flex justify-between items-start flex-wrap gap-3 mb-5">
                    <div>
                        <h2 class="font-bold text-xl text-[#2F5D3A]">
                            {{ $item->service_name }}
                        </h2>

                        @if ($isAdmin)
                            <p class="text-sm text-gray-500 mt-1">
                                Shelter:
                                {{ $item->shelter?->name ?? 'Tidak ditemukan' }}
                            </p>
                        @endif
                    </div>

                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        {{ $item->status === 'completed' ? 'bg-green-100 text-green-700' :
                           ($item->status === 'cancelled' ? 'bg-red-100 text-red-700' :
                           ($item->status === 'approved' ? 'bg-blue-100 text-blue-700' :
                           ($item->status === 'priced' ? 'bg-yellow-100 text-yellow-700' :
                           'bg-gray-100 text-gray-700'))) }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-700">
                    <p>
                        <strong>Nama Pemesan:</strong>
                        {{ $item->user?->name ?? 'Tidak ditemukan' }}
                    </p>

                    <p>
                        <strong>Hewan:</strong>
                        {{ $item->pet?->name ?? 'Tidak ditemukan' }}
                    </p>

                    <p>
                        <strong>Tanggal:</strong>
                        {{ $item->booking_date
                            ? \Illuminate\Support\Carbon::parse($item->booking_date)->format('d-m-Y')
                            : '-' }}
                    </p>

                    <p>
                        <strong>Waktu:</strong>
                        {{ $item->booking_time
                            ? substr($item->booking_time, 0, 5)
                            : '-' }}
                    </p>

                    <p>
                        <strong>Harga:</strong>
                        {{ $item->amount !== null
                            ? 'Rp ' . number_format($item->amount, 0, ',', '.')
                            : 'Belum ditentukan' }}
                    </p>

                    <p>
                        <strong>Status Pembayaran:</strong>
                        @if ($hasVerifiedPayment)
                            <span class="text-green-700 font-semibold">Terverifikasi</span>
                        @elseif ($hasActivePayment)
                            <span class="text-yellow-700 font-semibold">Menunggu pembayaran</span>
                        @else
                            <span class="text-gray-500">Belum ada pembayaran aktif</span>
                        @endif
                    </p>
                </div>

                <div class="mt-4">
                    <p class="text-sm font-semibold text-gray-700">Keterangan:</p>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $item->description ?: '-' }}
                    </p>

                    @if ($item->shelter_notes)
                        <p class="text-sm font-semibold text-gray-700 mt-3">
                            Catatan Shelter:
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $item->shelter_notes }}
                        </p>
                    @endif
                </div>

                {{-- Atur atau ubah harga --}}
                @if (!$isAdmin && in_array($item->status, ['pending', 'priced']) && !$hasActivePayment)
                    <form action="{{ route($priceRoute, $item) }}"
                          method="POST"
                          class="mt-5 border-t pt-5 space-y-3">
                        @csrf
                        @method('PATCH')

                        <h3 class="font-semibold text-gray-800">
                            {{ $item->status === 'priced' ? 'Ubah Harga Grooming' : 'Tentukan Harga Grooming' }}
                        </h3>

                        <input type="number"
                               name="amount"
                               min="1"
                               max="100000000"
                               required
                               value="{{ old('amount', $item->amount) }}"
                               placeholder="Masukkan harga (Rp)"
                               class="w-full border rounded-lg p-3">

                        <textarea name="shelter_notes"
                                  placeholder="Catatan untuk adopter (opsional)"
                                  class="w-full border rounded-lg p-3">{{ old('shelter_notes', $item->shelter_notes) }}</textarea>

                        <button type="submit"
                                class="bg-[#2F5D3A] hover:bg-[#244A2E] text-white px-5 py-2 rounded-lg">
                            {{ $item->status === 'priced' ? 'Perbarui Harga' : 'Kirim Harga' }}
                        </button>
                    </form>
                @endif

                {{-- Tandai booking selesai --}}
                @if ($item->status === 'approved' && $hasVerifiedPayment)
                    <form action="{{ route($statusRoute, $item) }}"
                          method="POST"
                          class="mt-5">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="completed">

                        <button type="submit"
                                class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-lg">
                            Tandai Selesai
                        </button>
                    </form>
                @endif

                {{-- Batalkan booking --}}
                @if (!in_array($item->status, ['completed', 'cancelled']) && !$hasActivePayment)
                    <form action="{{ route($cancelRoute, $item) }}"
                          method="POST"
                          class="mt-3"
                          onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                        @csrf
                        @method('PATCH')

                        @if (!$isAdmin)
                            <input type="hidden" name="status" value="cancelled">
                        @endif

                        <button type="submit"
                                class="border border-red-500 text-red-600 hover:bg-red-50 px-5 py-2 rounded-lg">
                            Batalkan Booking
                        </button>
                    </form>
                @endif

                {{-- Hapus booking khusus Admin jika belum memiliki riwayat pembayaran --}}
                @if ($isAdmin && !$hasPaymentHistory)
                    <form action="{{ route('admin.grooming.destroy', $item) }}"
                          method="POST"
                          class="mt-3"
                          onsubmit="return confirm('Yakin ingin menghapus booking ini secara permanen?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                            Hapus Booking
                        </button>
                    </form>
                @endif

            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-sm p-10 text-center">
                <h2 class="font-semibold text-gray-700">
                    Belum ada booking Grooming.
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Pesanan Grooming akan muncul di halaman ini.
                </p>
            </div>
        @endforelse

        <div class="mt-6">
            {{ $requests->links() }}
        </div>

    </div>
</div>
@endsection
