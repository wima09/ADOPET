
<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl overflow-hidden">
                <div class="p-6">

                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-gray-800">
                            Riwayat Pembayaran
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Daftar seluruh transaksi pembayaran Anda.
                        </p>
                    </div>

                    @if ($payments->isEmpty())
                        <div class="text-center py-12 text-gray-500">
                            <p>Belum ada riwayat pembayaran.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID Transaksi</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Layanan</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($payments as $payment)
                                        <tr>
                                            <td class="px-4 py-4 text-sm font-medium text-gray-700">
                                                #{{ $payment->id }}
                                            </td>

                                            <td class="px-4 py-4 text-sm text-gray-700">
                                                {{ ucfirst($payment->service_type) }}
                                            </td>

                                            <td class="px-4 py-4 text-sm text-gray-600">
                                                {{ $payment->paid_at?->format('d/m/Y H:i') ?? $payment->created_at->format('d/m/Y H:i') }}
                                            </td>

                                            <td class="px-4 py-4 text-sm font-semibold text-gray-700">
                                                Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                            </td>

                                            <td class="px-4 py-4 text-sm">
                                                @if ($payment->status === 'verified')
                                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">
                                                        Terverifikasi
                                                    </span>
                                                @elseif ($payment->status === 'rejected')
                                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                                        Ditolak
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-semibold">
                                                        Menunggu
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-4 text-sm whitespace-nowrap">
                                                <a href="{{ route('payments.show', $payment) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Detail
                                                </a>

                                                @if ($payment->status === 'verified')
                                                    <span class="mx-1 text-gray-300">|</span>
                                                    <a href="{{ route('payments.receipt', $payment) }}"
                                                       class="text-green-600 hover:underline font-medium">
                                                        Cetak Struk
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-5">
                            {{ $payments->links() }}
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
