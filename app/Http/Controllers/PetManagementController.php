<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetCategory;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetManagementController extends Controller
{
    /**
     * Daftar hewan untuk admin dan petugas shelter.
     */
        public function index(Request $request)
    {
        $user = $request->user();

        $query = Pet::with(['category', 'shelter'])
            ->latest();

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
    public function create()
    {
        $categories = PetCategory::orderBy('name')->get();

        return view('management.pets.create', compact('categories'));
    }

    /**
     * Menyimpan hewan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pet_category_id' => ['required', 'exists:pet_categories,id'],
            'breed' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:jantan,betina'],
            'age_months' => ['required', 'integer', 'min:0', 'max:300'],
            'size' => ['required', 'in:Kecil,Sedang,Besar'],
            'description' => ['required', 'string'],
            'health_status' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:tersedia,diadopsi,proses'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $shelter = $this->getShelterForUser($request);

        if (!$shelter) {
            return back()
                ->withInput()
                ->withErrors([
                    'shelter' => 'Akun petugas belum memiliki data shelter.',
                ]);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('pets', 'public');
        }

        $validated['shelter_id'] = $shelter->id;

        Pet::create($validated);

        return redirect()->route('management.pets.index')
            ->with('success', 'Data hewan berhasil ditambahkan.');
    }

    /**
     * Form edit.
     */
    public function edit(Pet $pet, Request $request)
    {
        $this->authorizePet($pet, $request);

        $categories = PetCategory::orderBy('name')->get();

        return view('management.pets.edit', compact('pet', 'categories'));
    }

    /**
     * Update data.
     */
    public function update(Request $request, Pet $pet)
    {
        $this->authorizePet($pet, $request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pet_category_id' => ['required', 'exists:pet_categories,id'],
            'breed' => ['nullable', 'string', 'max:255'],
            'gender' => ['required', 'in:jantan,betina'],
            'age_months' => ['required', 'integer', 'min:0', 'max:300'],
            'size' => ['required', 'in:Kecil,Sedang,Besar'],
            'description' => ['required', 'string'],
            'health_status' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:tersedia,diadopsi,proses'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($pet->image && !filter_var($pet->image, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($pet->image);
            }

            $validated['image'] = $request->file('image')
                ->store('pets', 'public');
        }

        $pet->update($validated);

        return redirect()->route('management.pets.index')
            ->with('success', 'Data hewan berhasil diperbarui.');
    }

    /**
     * Hapus hewan.
     */
    public function destroy(Pet $pet, Request $request)
    {
        $this->authorizePet($pet, $request);

        if ($pet->image && !filter_var($pet->image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($pet->image);
        }

        $pet->delete();

        return redirect()->route('management.pets.index')
            ->with('success', 'Data hewan berhasil dihapus.');
    }

    /**
     * Mendapatkan shelter sesuai role.
     */
    private function getShelterForUser(Request $request)
    {
        if ($request->user()->role === 'admin') {
            // Admin menggunakan shelter yang sudah tersedia.
            return Shelter::first();
        }

        return Shelter::where('user_id', $request->user()->id)->first();
    }

    /**
     * Membatasi petugas hanya untuk hewan shelter miliknya.
     */
    private function authorizePet(Pet $pet, Request $request): void
    {
        if ($request->user()->role === 'admin') {
            return;
        }

        $shelter = Shelter::where('user_id', $request->user()->id)
            ->first();

        if (!$shelter || $pet->shelter_id !== $shelter->id) {
            abort(403, 'Kamu tidak memiliki akses ke data hewan ini.');
        }
    }
}
