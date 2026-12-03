<?php

namespace App\Http\Controllers;

use App\Models\DoctorAvailability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DoctorAvailabilityController extends Controller
{
    public function index()
    {
        $this->ensureDoctor();

        $availabilities = Auth::user()
            ->doctorAvailabilities()
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('doctor.availabilities.index', compact('availabilities'));
    }

    public function store(Request $request)
    {
        $this->ensureDoctor();

        $validated = $request->validate([
            'service_type' => [
                'required',
                Rule::in(['consultation', 'vaccination', 'health_check']),
            ],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'slot_duration' => ['required', 'integer', 'between:15,120'],
        ]);

        $exists = Auth::user()->doctorAvailabilities()
            ->where('day_of_week', $validated['day_of_week'])
            ->where('start_time', $validated['start_time'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'start_time' => 'Jadwal dengan hari dan jam mulai tersebut sudah ada.',
                ])
                ->withInput();
        }

        Auth::user()->doctorAvailabilities()->create($validated);

        return redirect()
            ->route('doctor.availabilities.index')
            ->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function update(Request $request, DoctorAvailability $availability)
    {
        $this->ensureDoctor();
        $this->ensureAvailabilityOwner($availability);

        $validated = $request->validate([
            'service_type' => [
                'required',
                Rule::in(['consultation', 'vaccination', 'health_check']),
            ],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'slot_duration' => ['required', 'integer', 'between:15,120'],
            'is_active' => ['required', 'boolean'],
        ]);

        $exists = Auth::user()->doctorAvailabilities()
            ->where('day_of_week', $validated['day_of_week'])
            ->where('start_time', $validated['start_time'])
            ->where('id', '!=', $availability->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'start_time' => 'Jadwal dengan hari dan jam mulai tersebut sudah ada.',
                ])
                ->withInput();
        }

        $availability->update($validated);

        return back()->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    public function destroy(DoctorAvailability $availability)
    {
        $this->ensureDoctor();
        $this->ensureAvailabilityOwner($availability);

        $availability->delete();

        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    private function ensureDoctor(): void
    {
        abort_unless(Auth::user()?->role === 'doctor', 403, 'Akses khusus dokter.');
    }

    private function ensureAvailabilityOwner(DoctorAvailability $availability): void
    {
        abort_unless(
            $availability->doctor_id === Auth::id(),
            403,
            'Anda tidak memiliki akses ke jadwal ini.'
        );
    }
}
