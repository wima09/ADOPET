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
    | Menu Pengajuan Adopsi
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
    | Form Pengajuan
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
    | Simpan Pengajuan
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, Pet $pet)
    {
        if (Auth::user()->role !== 'adopter') {
            abort(403);
        }

        $validated = $request->validate([

            'full_name' => [
                'required',
                'string',
                'min:3',
                'max:150',
                'regex:/^(?=.*[aeiouAEIOU])[\pL\s.\'-]+$/u',
            ],

            'phone' => [
                'required',
                'regex:/^[0-9]{11,13}$/',
            ],

            'address' => [
                'required',
                'string',
                'min:10',
                'max:255',
                'regex:/^(?=.*[aeiouAEIOU])(?=.*\pL)[\pL0-9\s.,!?;:\'"()\/-]+$/u',
            ],

            'occupation' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^(?=.*[aeiouAEIOU])[\pL\s.,\'-]+$/u',
            ],

            'reason' => [
                'required',
                'string',
                'min:10',
                'max:5000',
                'regex:/^(?=.*[aeiouAEIOU])(?=.*\pL)[\pL0-9\s.,!?;:\'"()\/-]+$/u',
            ],

            'housing_condition' => [
                'required',
                'string',
                'min:10',
                'max:5000',
                'regex:/^(?=.*[aeiouAEIOU])(?=.*\pL)[\pL0-9\s.,!?;:\'"()\/-]+$/u',
            ],

            'experience' => [
                'required',
                'string',
                'min:10',
                'max:5000',
                'regex:/^(?=.*[aeiouAEIOU])(?=.*\pL)[\pL0-9\s.,!?;:\'"()\/-]+$/u',
            ],

            'commitment' => [
                'required',
                'string',
                'min:10',
                'max:5000',
                'regex:/^(?=.*[aeiouAEIOU])(?=.*\pL)[\pL0-9\s.,!?;:\'"()\/-]+$/u',
            ],

        ], [

            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.min' => 'Nama lengkap minimal 3 karakter.',
            'full_name.regex' => 'Nama harus berupa nama yang wajar, menggunakan huruf dan memiliki huruf vokal. Simbol sembarangan tidak diperbolehkan.',

            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP wajib terdiri dari 11 sampai 13 digit angka tanpa spasi atau simbol.',

            'address.required' => 'Alamat wajib diisi.',
            'address.min' => 'Alamat minimal 10 karakter.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'address.regex' => 'Alamat harus berisi teks yang wajar.',

            'occupation.required' => 'Pekerjaan wajib diisi.',
            'occupation.min' => 'Pekerjaan minimal 2 karakter.',
            'occupation.regex' => 'Pekerjaan hanya boleh berisi huruf dan tanda baca yang wajar.',

            'reason.required' => 'Alasan adopsi wajib diisi.',
            'reason.min' => 'Alasan adopsi minimal 10 karakter.',
            'reason.regex' => 'Alasan adopsi harus berisi kalimat yang dapat dibaca.',

            'housing_condition.required' => 'Kondisi tempat tinggal wajib diisi.',
            'housing_condition.min' => 'Kondisi tempat tinggal minimal 10 karakter.',
            'housing_condition.regex' => 'Kondisi tempat tinggal harus diisi dengan penjelasan yang wajar.',

            'experience.required' => 'Pengalaman memelihara hewan wajib diisi.',
            'experience.min' => 'Pengalaman memelihara hewan minimal 10 karakter.',
            'experience.regex' => 'Pengalaman memelihara hewan harus diisi dengan penjelasan yang wajar.',

            'commitment.required' => 'Komitmen adopsi wajib diisi.',
            'commitment.min' => 'Komitmen adopsi minimal 10 karakter.',
            'commitment.regex' => 'Komitmen adopsi harus diisi dengan penjelasan yang wajar.',
        ]);

        if ($pet->status !== 'tersedia') {
            return back()
                ->withInput()
                ->with('error', 'Hewan ini sudah tidak tersedia.');
        }

        $shelterId = $pet->shelter_id;

        if (!$shelterId || !Shelter::whereKey($shelterId)->exists()) {
            return back()
                ->withInput()
                ->with('error', 'Data shelter untuk hewan ini belum tersedia.');
        }

        $existing = AdoptionApplication::where('pet_id', $pet->id)
            ->where('adopter_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existing) {
            return back()
                ->withInput()
                ->with('error', 'Kamu sudah memiliki pengajuan aktif untuk hewan ini.');
        }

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
    | Riwayat Adopter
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
            'payments',
        ])
            ->where('adopter_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('adoptions.my', compact('applications'));
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Pengajuan Adopter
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
    | Membatalkan Pengajuan Adopsi
    |--------------------------------------------------------------------------
    */

    public function cancel(AdoptionApplication $application)
    {
        if (Auth::user()->role !== 'adopter') {
            abort(403);
        }

        if ($application->adopter_id !== Auth::id()) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($application) {

                $pet = Pet::whereKey($application->pet_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedApplication = AdoptionApplication::whereKey($application->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedApplication->adopter_id !== Auth::id()) {
                    abort(403);
                }

                if (!in_array($lockedApplication->status, ['pending', 'approved'])) {
                    throw new \RuntimeException(
                        'Pengajuan ini sudah tidak dapat dibatalkan.'
                    );
                }

                $oldStatus = $lockedApplication->status;

                if (
                    $oldStatus === 'approved' &&
                    $pet->status !== 'proses_adopsi'
                ) {
                    throw new \RuntimeException(
                        'Pengajuan sudah disetujui dan adopsi sudah selesai atau berubah status. Hubungi shelter untuk bantuan.'
                    );
                }

                $verifiedPayment = $lockedApplication->payments()
                    ->where('service_type', 'adoption')
                    ->where('status', 'verified')
                    ->exists();

                if ($verifiedPayment) {
                    throw new \RuntimeException(
                        'Pengajuan tidak dapat dibatalkan karena pembayaran sudah diverifikasi.'
                    );
                }

                $lockedApplication->update([
                    'status' => 'cancelled',
                    'review_notes' => 'Pengajuan dibatalkan oleh adopter.',
                    'reviewed_at' => now(),
                ]);

                $lockedApplication->payments()
                    ->where('service_type', 'adoption')
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'rejected',
                        'admin_notes' => 'Pembayaran dibatalkan karena adopter membatalkan pengajuan adopsi.',
                        'updated_at' => now(),
                    ]);

                if (
                    $oldStatus === 'approved' &&
                    $pet->status === 'proses_adopsi'
                ) {
                    $pet->update([
                        'status' => 'tersedia',
                        'owner_id' => null,
                    ]);
                }
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('adoptions.my')
            ->with('success', 'Pengajuan adopsi berhasil dibatalkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Pengajuan Shelter dan Admin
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
    | Detail Pengajuan Shelter dan Admin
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
    | Persetujuan atau Penolakan Shelter
    |--------------------------------------------------------------------------
    */

    public function review(Request $request, AdoptionApplication $application)
    {
        $role = Auth::user()->role;
        
        if (!in_array($role, ['admin', 'shelter'])) {
            abort(403);
        }

        if ($role === 'shelter') {
            $shelter = Shelter::where('user_id', Auth::id())->firstOrFail();

            if ($application->shelter_id !== $shelter->id) {
                abort(403);
            }
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'review_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $isFreeAdoption = DB::transaction(function () use (
                $application,
                $validated
            ) {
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

                if ($validated['decision'] === 'rejected') {
                    $lockedApplication->update([
                        'status' => 'rejected',
                        'review_notes' => $validated['review_notes'] ?? null,
                        'reviewed_at' => now(),
                    ]);

                    return false;
                }

                if ($pet->status !== 'tersedia') {
                    throw new \RuntimeException(
                        'Hewan ini sudah tidak tersedia untuk diadopsi.'
                    );
                }

                $isFree = (int) $pet->adoption_fee === 0;

                $lockedApplication->update([
                    'status' => 'approved',
                    'review_notes' => $validated['review_notes'] ?? null,
                    'reviewed_at' => now(),
                ]);

                if ($isFree) {
                    $pet->update([
                        'status' => 'diadopsi',
                        'owner_id' => $lockedApplication->adopter_id,
                    ]);
                } else {
                    $pet->update([
                        'status' => 'proses_adopsi',
                    ]);

                    $existingPayment = $lockedApplication->payments()
                        ->where('service_type', 'adoption')
                        ->first();

                    if (!$existingPayment) {
                        $lockedApplication->payments()->create([
                            'user_id' => $lockedApplication->adopter_id,
                            'service_type' => 'adoption',
                            'amount' => $pet->adoption_fee,
                            'payment_method' => 'bank_transfer',
                            'status' => 'pending',
                        ]);
                    }
                }

                AdoptionApplication::where('pet_id', $pet->id)
                    ->where('id', '!=', $lockedApplication->id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'rejected',
                        'review_notes' => 'Hewan telah disetujui untuk calon adopter lain.',
                        'reviewed_at' => now(),
                    ]);

                return $isFree;
            });

        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($validated['decision'] === 'rejected') {
            return redirect()
                ->route('shelter.adoptions.index')
                ->with('success', 'Pengajuan berhasil ditolak.');
        }

        return redirect()
            ->route('shelter.adoptions.index')
            ->with(
                'success',
                $isFreeAdoption
                    ? 'Pengajuan disetujui. Adopsi gratis berhasil diselesaikan.'
                    : 'Pengajuan disetujui. Tagihan pembayaran berhasil dibuat.'
            );
    }
}
