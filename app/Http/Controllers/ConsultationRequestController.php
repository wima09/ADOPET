<?php

namespace App\Http\Controllers;

use App\Models\ConsultationRequest;
use App\Models\DoctorAvailability;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationRequestController extends Controller
{
    // Menampilkan formulir pengajuan konsultasi
    public function create()
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $pets = Pet::where(function ($query) {
            $query->where('owner_id', Auth::id())
                ->orWhere(function ($query) {
                    $query->whereNull('owner_id')
                        ->whereNotNull('shelter_id');
                });
        })
            ->with(['category', 'shelter'])
            ->get();

        $doctors = User::where('role', 'doctor')->get();

        return view('consultations.create', compact('pets', 'doctors'));
    }

    // Menyimpan permintaan konsultasi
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

        // Pastikan hewan merupakan hewan milik pengguna
        // atau hewan yang terdaftar dari shelter.
        $pet = Pet::where('id', $validated['pet_id'])
            ->where(function ($query) {
                $query->where('owner_id', Auth::id())
                    ->orWhere(function ($query) {
                        $query->whereNull('owner_id')
                            ->whereNotNull('shelter_id');
                    });
            })
            ->firstOrFail();

        // Pastikan akun tujuan benar-benar dokter.
        $doctor = User::where('id', $validated['doctor_id'])
            ->where('role', 'doctor')
            ->firstOrFail();

        // Cek apakah dokter memiliki jadwal aktif
        // pada hari dan jam yang dipilih.
        $dayOfWeek = \Carbon\Carbon::parse(
            $validated['consultation_date']
        )->dayOfWeek;

        $availability = DoctorAvailability::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->where('start_time', '<=', $validated['consultation_time'])
            ->where('end_time', '>', $validated['consultation_time'])
            ->first();

        if (!$availability) {
            return back()
                ->withErrors([
                    'consultation_time' => 'Dokter tidak memiliki jadwal praktik pada hari dan jam tersebut.'
                ])
                ->withInput();
        }


        // Pastikan jam yang dipilih sesuai interval durasi konsultasi.
        $startTime = \Carbon\Carbon::parse($availability->start_time);
        $endTime = \Carbon\Carbon::parse($availability->end_time);
        $chosenTime = \Carbon\Carbon::parse($validated['consultation_time']);

        $minutesFromStart = (int) ($startTime->diffInSeconds($chosenTime) / 60);

        $validSlot = $chosenTime->lt($endTime)
            && $chosenTime->copy()->addMinutes($availability->slot_duration)->lte($endTime)
            && $minutesFromStart % $availability->slot_duration === 0;

        if (!$validSlot) {
            return back()
                ->withErrors([
                    'consultation_time' => 'Jam konsultasi harus mengikuti interval jadwal praktik dokter.'
                ])
                ->withInput();
        }


        // Cek apakah slot sudah dipesan.
        $slotOccupied = ConsultationRequest::where('doctor_id', $doctor->id)
            ->whereDate('consultation_date', $validated['consultation_date'])
            ->whereTime('consultation_time', $validated['consultation_time'])
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($slotOccupied) {
            return back()
                ->withErrors([
                    'consultation_time' => 'Slot konsultasi tersebut sudah memiliki permintaan.'
                ])
                ->withInput();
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

        return redirect()
            ->route('consultations.my')
            ->with('success', 'Permintaan konsultasi berhasil dikirim.');
    }

    // Menampilkan riwayat konsultasi adopter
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
}