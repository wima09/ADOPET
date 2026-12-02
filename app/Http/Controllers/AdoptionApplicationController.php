<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Shelter;
use App\Models\AdoptionApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdoptionApplicationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menu "Pengajuan Adopsi" - arahkan sesuai role
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $role = Auth::user()->role;

        if ($role === 'adopter') {
            return redirect()->route('adoptions.my');
        }

        if (in_array($role, ['shelter', 'admin'])) {
            return redirect()->route('shelter.adoptions.index');
        }

        abort(403);
    }


    /*
    |--------------------------------------------------------------------------
    | Form pengajuan
    |--------------------------------------------------------------------------
    */

    public function create(Pet $pet)
    {
        if (Auth::user()->role !== 'adopter') {
            abort(403);
        }

        if ($pet->status !== 'tersedia') {
            return redirect()
                ->route('adoption')
                ->with('error', 'Hewan ini sudah tidak tersedia.');
        }

        return view('adoptions.create', compact('pet'));
    }


    /*
    |--------------------------------------------------------------------------
    | Simpan pengajuan
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, Pet $pet)
    {
        if (Auth::user()->role !== 'adopter') {
            abort(403);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'occupation' => ['required', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:5000'],
            'housing_condition' => ['required', 'string', 'max:5000'],
            'experience' => ['required', 'string', 'max:5000'],
            'commitment' => ['required', 'string', 'max:5000'],
        ]);

        if ($pet->status !== 'tersedia') {
            return back()
                ->withInput()
                ->with('error', 'Hewan ini sudah tidak tersedia.');
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan shelter pemilik hewan ditemukan
        |--------------------------------------------------------------------------
        */

        $shelterId = $pet->shelter_id;

        if (!$shelterId || !Shelter::whereKey($shelterId)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Data shelter untuk hewan ini belum tersedia.');
        }

        /*
        |--------------------------------------------------------------------------
        | Cek pengajuan sebelumnya
        |--------------------------------------------------------------------------
        */

        $existing = AdoptionApplication::where('pet_id', $pet->id)
            ->where('adopter_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existing) {
            return back()
                ->withInput()
                ->with('error', 'Kamu sudah memiliki pengajuan aktif untuk hewan ini.');
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan pengajuan
        |--------------------------------------------------------------------------
        */

        AdoptionApplication::create([
            'pet_id' => $pet->id,
            'adopter_id' => Auth::id(),
            'shelter_id' => $shelterId,

            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'occupation' => $validated['occupation'],

            'reason' => $validated['reason'],
            'housing_condition' => $validated['housing_condition'],
            'experience' => $validated['experience'],
            'commitment' => $validated['commitment'],

            'status' => 'pending',
        ]);

        return redirect()
            ->route('adoptions.my')
            ->with('success', 'Pengajuan adopsi berhasil dikirim!');
    }


    /*
    |--------------------------------------------------------------------------
    | Riwayat adopter
    |--------------------------------------------------------------------------
    */

    public function myApplications()
    {
        if (Auth::user()->role !== 'adopter') {
            abort(403);
        }

        $applications = AdoptionApplication::with([
                'pet',
                'shelter',
            ])
            ->where('adopter_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('adoptions.my', compact('applications'));
    }


    /*
    |--------------------------------------------------------------------------
    | Detail pengajuan adopter
    |--------------------------------------------------------------------------
    */

    public function showMyApplication(AdoptionApplication $application)
    {
        if (Auth::user()->role !== 'adopter') {
            abort(403);
        }

        if ($application->adopter_id !== Auth::id()) {
            abort(403);
        }

        $application->load(['pet', 'shelter']);

        return view('adoptions.show', compact('application'));
    }


    /*
    |--------------------------------------------------------------------------
    | Daftar pengajuan (shelter: miliknya saja, admin: semua)
    |--------------------------------------------------------------------------
    */

    public function shelterApplications(Request $request)
    {
        $role = Auth::user()->role;

        if (!in_array($role, ['shelter', 'admin'])) {
            abort(403);
        }

        $shelter = Shelter::where('user_id', Auth::id())->first();

        if ($role === 'shelter' && !$shelter) {
            abort(404, 'Profil shelter tidak ditemukan.');
        }

        $query = AdoptionApplication::with([
            'pet',
            'adopter',
        ]);

        // Shelter hanya melihat pengajuan miliknya, admin melihat semua
        if ($role === 'shelter') {
            $query->where('shelter_id', $shelter->id);
        }

        if ($request->filled('status')) {
            $request->validate([
                'status' => [
                    'in:pending,approved,rejected,cancelled',
                ],
            ]);

            $query->where('status', $request->status);
        }

        $applications = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'shelter.adoptions.index',
            compact('applications', 'shelter')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Detail pengajuan (shelter: miliknya saja, admin: semua)
    |--------------------------------------------------------------------------
    */

    public function shelterShow(AdoptionApplication $application)
    {
        $role = Auth::user()->role;

        if (!in_array($role, ['shelter', 'admin'])) {
            abort(403);
        }

        if ($role === 'shelter') {
            $shelter = Shelter::where('user_id', Auth::id())->firstOrFail();

            if ($application->shelter_id !== $shelter->id) {
                abort(403);
            }
        }

        $application->load(['pet', 'adopter', 'shelter']);

        return view(
            'shelter.adoptions.show',
            compact('application')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Persetujuan atau penolakan (khusus shelter)
    |--------------------------------------------------------------------------
    */

    public function review(Request $request, AdoptionApplication $application)
    {
        if (Auth::user()->role !== 'shelter') {
            abort(403);
        }

        $shelter = Shelter::where('user_id', Auth::id())->firstOrFail();

        if ($application->shelter_id !== $shelter->id) {
            abort(403);
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            DB::transaction(function () use ($application, $validated) {

                /*
                |--------------------------------------------------------------------------
                | Kunci data hewan agar tidak disetujui bersamaan
                |--------------------------------------------------------------------------
                */

                $pet = Pet::whereKey($application->pet_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedApplication = AdoptionApplication::whereKey($application->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedApplication->status !== 'pending') {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah ditinjau sebelumnya.'
                    );
                }

                if ($validated['decision'] === 'approved') {

                    if ($pet->status !== 'tersedia') {
                        throw new \RuntimeException(
                            'Hewan ini sudah tidak tersedia untuk diadopsi.'
                        );
                    }

                    $lockedApplication->update([
                        'status' => 'approved',
                        'review_notes' => $validated['review_notes'] ?? null,
                        'reviewed_at' => now(),
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Tandai hewan sudah diadopsi
                    |--------------------------------------------------------------------------
                    */

                    $pet->update([
                        'status' => 'diadopsi',
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | Tutup pengajuan pending lain untuk hewan yang sama
                    |--------------------------------------------------------------------------
                    */

                    AdoptionApplication::where('pet_id', $pet->id)
                        ->where('id', '!=', $lockedApplication->id)
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'rejected',
                            'review_notes' => 'Hewan telah diadopsi oleh calon adopter lain.',
                            'reviewed_at' => now(),
                        ]);

                } else {

                    $lockedApplication->update([
                        'status' => 'rejected',
                        'review_notes' => $validated['review_notes'] ?? null,
                        'reviewed_at' => now(),
                    ]);
                }
            });

        } catch (\RuntimeException $e) {

            return back()->with('error', $e->getMessage());

        }

        return redirect()
            ->route('shelter.adoptions.index')
            ->with(
                'success',
                $validated['decision'] === 'approved'
                    ? 'Pengajuan berhasil disetujui. Hewan telah ditandai diadopsi.'
                    : 'Pengajuan berhasil ditolak.'
            );
    }
}