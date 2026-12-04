<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\PetCategory;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class PetManagementController extends Controller
{
    /**
     * Daftar hewan untuk admin dan shelter.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Pet::with(['category', 'shelter'])->latest();

        if ($user->role === 'shelter') {
            $shelter = Shelter::where('user_id', $user->id)->first();

            if (!$shelter) {
                $pets = collect();

                return view('management.pets.index', compact('pets'));
            }

            $query->where('shelter_id', $shelter->id);
        }

        if ($request->filled('search')) {
            $search = '%' . mb_strtolower($request->search) . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', [$search])
                    ->orWhereRaw('LOWER(breed) LIKE ?', [$search]);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pets = $query->paginate(10)->withQueryString();

        return view('management.pets.index', compact('pets'));
    }

    /**
     * Form tambah hewan.
     */
    public function create(Request $request)
    {
        $categories = PetCategory::orderBy('name')->get();

        $shelters = $request->user()->role === 'admin'
            ? Shelter::orderBy('name')->get()
            : collect();

        return view('management.pets.create', compact(
            'categories',
            'shelters'
        ));
    }

    /**
     * Menyimpan hewan baru.
     */
    public function store(Request $request)
    {
        $isAdmin = $request->user()->role === 'admin';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pet_category_id' => ['required', 'exists:pet_categories,id'],
            'breed' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:jantan,betina'],
            'age_months' => ['required', 'integer', 'min:0', 'max:300'],
            'size' => ['required', 'in:Kecil,Sedang,Besar'],
            'description' => ['required', 'string'],
            'health_status' => ['required', 'string', 'max:255'],
            'adoption_fee' => ['required', 'integer', 'min:0'],
            'status' => [
                'required',
                'in:tersedia,proses_adopsi,diadopsi'
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'shelter_id' => $isAdmin
                ? ['required', 'exists:shelters,id']
                : ['prohibited'],
        ]);

        if ($isAdmin) {
            $shelter = Shelter::findOrFail($validated['shelter_id']);
        } else {
            $shelter = Shelter::where(
                'user_id',
                $request->user()->id
            )->first();

            if (!$shelter) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'shelter' => 'Akun shelter belum memiliki data shelter.'
                    ]);
            }
        }

        if ($request->hasFile('image')) {
            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk('supabase');

            $path = $disk->putFile('', $request->file('image'));
            $validated['image'] = $disk->url($path);
        }

        $validated['shelter_id'] = $shelter->id;

        Pet::create($validated);

        return redirect()
            ->route('management.pets.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    /**
     * Form edit hewan.
     */
    public function edit(Pet $pet, Request $request)
    {
        $this->authorizePet($pet, $request);

        $categories = PetCategory::orderBy('name')->get();

        $shelters = $request->user()->role === 'admin'
            ? Shelter::orderBy('name')->get()
            : collect();

        return view('management.pets.edit', compact(
            'pet',
            'categories',
            'shelters'
        ));
    }

    /**
     * Memperbarui data hewan.
     */
    public function update(Request $request, Pet $pet)
    {
        $this->authorizePet($pet, $request);

        $isAdmin = $request->user()->role === 'admin';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pet_category_id' => ['required', 'exists:pet_categories,id'],
            'breed' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:jantan,betina'],
            'age_months' => ['required', 'integer', 'min:0', 'max:300'],
            'size' => ['required', 'in:Kecil,Sedang,Besar'],
            'description' => ['required', 'string'],
            'health_status' => ['required', 'string', 'max:255'],
            'adoption_fee' => ['required', 'integer', 'min:0'],
            'status' => [
                'required',
                'in:tersedia,proses_adopsi,diadopsi'
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'shelter_id' => $isAdmin
                ? ['required', 'exists:shelters,id']
                : ['prohibited'],
        ]);

        if ($isAdmin) {
            $shelter = Shelter::findOrFail($validated['shelter_id']);
        } else {
            $shelter = Shelter::where(
                'user_id',
                $request->user()->id
            )->first();

            if (!$shelter || $pet->shelter_id !== $shelter->id) {
                abort(403, 'Kamu tidak memiliki akses ke data hewan ini.');
            }
        }

        if ($request->hasFile('image')) {
            if (
                $pet->image &&
                !filter_var($pet->image, FILTER_VALIDATE_URL)
            ) {
                Storage::disk('public')->delete($pet->image);
            }

            $validated['image'] = $request->file('image')
                ->store('pets', 'public');
        }

        $validated['shelter_id'] = $shelter->id;

        DB::transaction(function () use ($pet, $validated) {

            // Mengunci data hewan selama proses pembaruan.
            $lockedPet = Pet::whereKey($pet->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengetahui status hewan sebelum diperbarui.
            $wasAvailable = $lockedPet->status === 'tersedia';

            // Jika hewan dikembalikan menjadi tersedia,
            // lepaskan kepemilikan adopter sebelumnya.
            if ($validated['status'] === 'tersedia') {
                $validated['owner_id'] = null;
            }

            $lockedPet->update($validated);

            // Proses sinkronisasi jika hewan dikembalikan menjadi tersedia.
            if ($validated['status'] === 'tersedia') {

                // Jika sebelumnya sudah tersedia, batalkan hanya approved.
                // Jika sebelumnya tidak tersedia, batalkan pending dan approved.
                $statusesToCancel = $wasAvailable
                    ? ['approved']
                    : ['pending', 'approved'];

                $applications = AdoptionApplication::where(
                    'pet_id',
                    $lockedPet->id
                )
                    ->whereIn('status', $statusesToCancel)
                    ->get();

                $applicationIds = $applications->pluck('id');

                if ($applicationIds->isNotEmpty()) {

                    // Membatalkan pengajuan tanpa menghapus riwayat.
                    AdoptionApplication::whereIn('id', $applicationIds)
                        ->update([
                            'status' => 'cancelled',
                            'review_notes' => 'Pengajuan dibatalkan karena status hewan dikembalikan menjadi tersedia.',
                            'reviewed_at' => now(),
                            'updated_at' => now(),
                        ]);

                    // Menolak hanya pembayaran adopsi yang masih pending.
                    // Pembayaran verified tidak akan diubah.
                    Payment::where(
                        'payable_type',
                        (new AdoptionApplication())->getMorphClass()
                    )
                        ->whereIn('payable_id', $applicationIds)
                        ->where('service_type', 'adoption')
                        ->where('status', 'pending')
                        ->update([
                            'status' => 'rejected',
                            'admin_notes' => 'Pembayaran dibatalkan karena pengajuan adopsi ditutup dan hewan dikembalikan menjadi tersedia.',
                            'updated_at' => now(),
                        ]);
                }
            }
        });

        return redirect()
            ->route('management.pets.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    /**
     * Menghapus hewan.
     */
    public function destroy(Pet $pet)
    {
        if ($pet->adoptionApplications()->exists()) {
            return back()->with('error', 'Hewan ini tidak bisa dihapus karena masih memiliki pengajuan adopsi.');
        }

        if ($pet->image && !filter_var($pet->image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($pet->image);
        }

        $pet->delete();

        return redirect()->route('management.pets.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }

    /**
     * Memastikan shelter hanya mengakses hewan miliknya.
     */
    private function authorizePet(Pet $pet, Request $request): void
    {
        if ($request->user()->role === 'admin') {
            return;
        }

        $shelter = Shelter::where(
            'user_id',
            $request->user()->id
        )->first();

        if (!$shelter || $pet->shelter_id !== $shelter->id) {
            abort(403, 'Kamu tidak memiliki akses ke data hewan ini.');
        }
    }
}
