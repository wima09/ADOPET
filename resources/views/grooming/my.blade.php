
@extends('layouts.app')

@section('title', 'Booking Grooming Saya - ADOPET')

@section('content')
<div class="min-h-screen bg-[#FAF5EC] py-10">
    <div class="max-w-5xl mx-auto px-5">
        <h1 class="text-2xl font-bold text-[#2F5D3A] mb-6">Booking Grooming Saya</h1>

        @foreach ($requests as $item)
            <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
                <div class="flex justify-between flex-wrap gap-3">
                    <h2 class="font-bold text-lg">{{ $item->service_name }}</h2>
                    <span class="text-sm font-semibold text-[#2F5D3A]">{{ ucfirst($item->status) }}</span>
                </div>

                <p class="mt-2">Hewan: {{ $item->pet->name }}</p>
                <p>Shelter: {{ $item->shelter->name }}</p>
                <p>Tanggal: {{ $item->booking_date->format('d-m-Y') }}</p>
                <p>Waktu: {{ substr($item->booking_time, 0, 5) }}</p>
                <p>Harga:
                    <strong>
                        {{ $item->amount ? 'Rp '.number_format($item->amount, 0, ',', '.') : 'Menunggu penentuan harga' }}
                    </strong>
                </p>

                @if ($item->shelter_notes)
                    <p class="mt-2">Catatan Shelter: {{ $item->shelter_notes }}</p>
                @endif

                @if ($item->status === 'priced')
                    <form action="{{ route('grooming.accept-price', $item) }}" method="POST" class="mt-4">
                        @csrf
                        <button class="bg-[#2F5D3A] text-white px-5 py-2 rounded-lg">
                            Setujui Harga dan Lanjut Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        @endforeach

        {{ $requests->links() }}
    </div>
</div>
@endsection
