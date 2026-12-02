<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Jadwal Praktik Dokter
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Atur hari dan jam praktik agar adopter dapat memilih jadwal konsultasi.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-8 rounded-xl bg-white p-6 shadow-sm">
                <h3 class="mb-5 text-lg font-semibold text-gray-800">
                    Tambah Jadwal Praktik
                </h3>

                <form action="{{ route('doctor.availabilities.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Hari Praktik
                            </label>

                            <select name="day_of_week" required
                                class="w-full rounded-lg border-gray-300">
                                <option value="">Pilih hari</option>
                                @foreach ([
                                    0 => 'Minggu',
                                    1 => 'Senin',
                                    2 => 'Selasa',
                                    3 => 'Rabu',
                                    4 => 'Kamis',
                                    5 => 'Jumat',
                                    6 => 'Sabtu'
                                ] as $value => $day)
                                    <option value="{{ $value }}"
                                        {{ old('day_of_week') == $value ? 'selected' : '' }}>
                                        {{ $day }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Durasi Konsultasi
                            </label>

                            <select name="slot_duration" required
                                class="w-full rounded-lg border-gray-300">
                                <option value="15">15 menit</option>
                                <option value="30" selected>30 menit</option>
                                <option value="45">45 menit</option>
                                <option value="60">60 menit</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Jam Mulai
                            </label>
                            <input type="time" name="start_time"
                                value="{{ old('start_time') }}" required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Jam Selesai
                            </label>
                            <input type="time" name="end_time"
                                value="{{ old('end_time') }}" required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>

                    <button type="submit"
                        class="mt-6 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Simpan Jadwal
                    </button>
                </form>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="mb-5 text-lg font-semibold text-gray-800">
                    Daftar Jadwal Praktik
                </h3>

                @if ($availabilities->isEmpty())
                    <div class="rounded-lg bg-gray-50 p-8 text-center text-gray-500">
                        Belum ada jadwal praktik. Silakan tambahkan jadwal terlebih dahulu.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="p-3">Hari</th>
                                    <th class="p-3">Jam Praktik</th>
                                    <th class="p-3">Durasi Sesi</th>
                                    <th class="p-3">Status</th>
                                    <th class="p-3">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($availabilities as $availability)
                                    <tr class="border-b">
                                        <td class="p-3 font-medium">
                                            {{ [
                                                'Minggu', 'Senin', 'Selasa',
                                                'Rabu', 'Kamis', 'Jumat', 'Sabtu'
                                            ][$availability->day_of_week] }}
                                        </td>

                                        <td class="p-3">
                                            {{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}
                                            -
                                            {{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}
                                        </td>

                                        <td class="p-3">
                                            {{ $availability->slot_duration }} menit
                                        </td>

                                        <td class="p-3">
                                            @if ($availability->is_active)
                                                <span class="rounded-full bg-green-100 px-3 py-1 text-green-700">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="rounded-full bg-gray-100 px-3 py-1 text-gray-600">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="p-3">
                                            <div class="flex flex-wrap gap-2">
                                                <form action="{{ route('doctor.availabilities.update', $availability) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <input type="hidden" name="day_of_week"
                                                        value="{{ $availability->day_of_week }}">
                                                    <input type="hidden" name="start_time"
                                                        value="{{ \Carbon\Carbon::parse($availability->start_time)->format('H:i') }}">
                                                    <input type="hidden" name="end_time"
                                                        value="{{ \Carbon\Carbon::parse($availability->end_time)->format('H:i') }}">
                                                    <input type="hidden" name="slot_duration"
                                                        value="{{ $availability->slot_duration }}">
                                                    <input type="hidden" name="is_active"
                                                        value="{{ $availability->is_active ? 0 : 1 }}">

                                                    <button type="submit"
                                                        class="rounded-lg bg-yellow-100 px-3 py-2 text-yellow-800 hover:bg-yellow-200">
                                                        {{ $availability->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('doctor.availabilities.destroy', $availability) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="rounded-lg bg-red-100 px-3 py-2 text-red-700 hover:bg-red-200">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
