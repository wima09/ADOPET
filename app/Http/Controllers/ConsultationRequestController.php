<?php

namespace App\Http\Controllers;

use App\Models\ConsultationRequest;
use App\Models\DoctorAvailability;
use App\Models\Pet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConsultationRequestController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Daftar konsultasi (dokter: miliknya saja, admin: semua)
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = Auth::user();

        abort_unless(in_array($user->role, ['doctor', 'admin'], true), 403);

        $query = ConsultationRequest::with(['pet', 'user', 'doctor'])
            ->orderByDesc('consultation_date')
            ->orderByDesc('consultation_time');

        if ($user->role === 'doctor') {
            $query->where('doctor_id', $user->id);
        }

        if ($request->filled('status')) {
            $request->validate([
                'status' => ['in:pending,approved,rejected,completed,cancelled'],
            ]);

            $query->where('status', $request->status);
        }

        $consultations = $query->paginate(10)->withQueryString();

        return view('consultations.index', compact('consultations'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form pengajuan konsultasi (adopter)
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $pets = $this->selectablePets()
            ->with(['category', 'shelter'])
            ->get();

        $doctors = User::where('role', 'doctor')
            ->with(['doctorAvailabilities' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('day_of_week')
                    ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get();

        return view('consultations.create', compact('pets', 'doctors'));
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar jam tersedia untuk dokter dan tanggal tertentu (JSON)
    |--------------------------------------------------------------------------
    */

    public function slots(Request $request)
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $isDoctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'doctor')
            ->exists();

        if (!$isDoctor) {
            return response()->json(['slots' => []]);
        }

        return response()->json([
            'slots' => $this->availableSlots((int) $validated['doctor_id'], $validated['date']),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan permintaan konsultasi
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $validated = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'consultation_date' => ['required', 'date', 'after_or_equal:today'],
            'consultation_time' => ['required', 'date_format:H:i'],
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        // Hewan harus milik pengguna atau hewan terdaftar dari shelter
        $pet = $this->selectablePets()
            ->where('id', $validated['pet_id'])
            ->firstOrFail();

        // Akun tujuan harus benar-benar dokter
        $doctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'doctor')
            ->firstOrFail();

        try {
            DB::transaction(function () use ($validated, $doctor, $pet) {

                // Jam harus termasuk slot yang masih tersedia
                $slots = $this->availableSlots(
                    $doctor->id,
                    $validated['consultation_date']
                );

                if (!in_array($validated['consultation_time'], $slots, true)) {
                    throw new \RuntimeException(
                        'Jam yang dipilih tidak tersedia. Silakan pilih jadwal lain.'
                    );
                }

                ConsultationRequest::create([
                    'user_id' => Auth::id(),
                    'doctor_id' => $doctor->id,
                    'pet_id' => $pet->id,
                    'consultation_date' => $validated['consultation_date'],
                    'consultation_time' => $validated['consultation_time'],
                    'reason' => $validated['reason'],
                    'status' => 'pending',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['consultation_time' => $e->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('consultations.my')
            ->with('success', 'Permintaan konsultasi berhasil dikirim.');
    }

    /*
    |--------------------------------------------------------------------------
    | Riwayat konsultasi adopter
    |--------------------------------------------------------------------------
    */

    public function myRequests()
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $consultations = Auth::user()
            ->consultationRequests()
            ->with(['pet', 'doctor'])
            ->latest()
            ->get();

        return view('consultations.my', compact('consultations'));
    }

    /*
    |--------------------------------------------------------------------------
    | Dokter mengubah status konsultasi
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, ConsultationRequest $consultation)
    {
        abort_unless(
            Auth::user()->role === 'doctor'
                && $consultation->doctor_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected,completed'],
        ]);

        // Alur status yang diizinkan
        $allowed = [
            'pending' => ['approved', 'rejected'],
            'approved' => ['completed'],
        ];

        if (!in_array($validated['decision'], $allowed[$consultation->status] ?? [], true)) {
            return back()->with(
                'error',
                'Status konsultasi ini tidak dapat diubah ke pilihan tersebut.'
            );
        }

        $consultation->update(['status' => $validated['decision']]);

        return back()->with('success', 'Status konsultasi berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | Adopter membatalkan konsultasi
    |--------------------------------------------------------------------------
    */

    public function cancel(ConsultationRequest $consultation)
    {
        abort_unless(
            Auth::user()->role === 'adopter'
                && $consultation->user_id === Auth::id(),
            403
        );

        if (!in_array($consultation->status, ['pending', 'approved'], true)) {
            return back()->with(
                'error',
                'Konsultasi ini sudah tidak dapat dibatalkan.'
            );
        }

        $consultation->update(['status' => 'cancelled']);

        return back()->with('success', 'Konsultasi berhasil dibatalkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    // Hewan yang boleh dipilih untuk konsultasi
    private function selectablePets()
    {
        return Pet::where(function ($query) {
            $query->where('owner_id', Auth::id())
                ->orWhere(function ($query) {
                    $query->whereNull('owner_id')
                        ->whereNotNull('shelter_id');
                });
        });
    }

    // Membuat daftar jam kosong dari jadwal praktik dokter pada tanggal tertentu
    private function availableSlots(int $doctorId, string $date): array
    {
        $dayOfWeek = Carbon::parse($date)->dayOfWeek;

        $availabilities = DoctorAvailability::where('doctor_id', $doctorId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->get();

        // Jam yang sudah dipesan (menunggu atau disetujui)
        $booked = ConsultationRequest::where('doctor_id', $doctorId)
            ->whereDate('consultation_date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->pluck('consultation_time')
            ->map(fn ($time) => substr((string) $time, 0, 5))
            ->all();

        $now = now();
        $slots = [];

        foreach ($availabilities as $availability) {
            $cursor = Carbon::parse($date . ' ' . $availability->start_time);
            $end = Carbon::parse($date . ' ' . $availability->end_time);
            $duration = max((int) $availability->slot_duration, 1);

            while ($cursor->copy()->addMinutes($duration)->lte($end)) {
                $time = $cursor->format('H:i');

                // Lewati jam yang sudah lewat atau sudah dipesan
                if ($cursor->gt($now) && !in_array($time, $booked, true)) {
                    $slots[] = $time;
                }

                $cursor->addMinutes($duration);
            }
        }

        $slots = array_values(array_unique($slots));
        sort($slots);

        return $slots;
    }
}