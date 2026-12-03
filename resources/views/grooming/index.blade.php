
@extends('layouts.app')

@section('title', 'Kelola Grooming - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="max-w-6xl mx-auto px-5">
        <h1 class="text-2xl font-bold text-[#2F5D3A] mb-6">Kelola Booking Grooming</h1>

        @foreach ($requests as $item)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
                <div class="flex justify-between flex-wrap gap-3">
                    <h2 class="font-bold text-lg">{{ $item->service_name }}</h2>
                    <span class="font-semibold text-[#2F5D3A]">{{ ucfirst($item->status) }}</span>
                </div>

                <p>Nama Pemesan: {{ $item->user->name }}</p>
                <p>Hewan: {{ $item->pet->name }}</p>
                <p>Tanggal: {{ $item->booking_date->format('d-m-Y') }}</p>
                <p>Waktu: {{ substr($item->booking_time, 0, 5) }}</p>
                <p>Keterangan: {{ $item->description ?: '-' }}</p>

                @if ($item->status === 'pending')
                    <form action="{{ route('shelter.grooming.price', $item) }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="amount" min="1" required
                               placeholder="Tentukan harga (Rp)"
                               class="w-full border rounded-lg p-3">
                        <textarea name="shelter_notes" placeholder="Catatan untuk adopter"
                                  class="w-full border rounded-lg p-3"></textarea>
                        <button class="bg-[#2F5D3A] text-white px-5 py-2 rounded-lg">
                            Kirim Harga
                        </button>
                    </form>
                @endif

                @if ($item->status === 'approved' && $item->payments->where('status', 'verified')->isNotEmpty())
                    <form action="{{ route('shelter.grooming.status', $item) }}" method="POST" class="mt-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button class="bg-[#2F5D3A] text-white px-5 py-2 rounded-lg">
                            Tandai Selesai
                        </button>
                    </form>
                @endif
            </div>
        @endforeach

        {{ $requests->links() }}
    </div>
</div>
@endsection
