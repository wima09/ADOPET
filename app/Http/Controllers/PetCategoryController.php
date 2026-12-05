<?php

namespace App\Http\Controllers;

use App\Models\PetCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetCategoryController extends Controller
{
    private function checkAdmin()
    : void
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Kamu tidak memiliki akses.');
        }
    }

    // Menampilkan kategori
    public function index()
    {
        $this->checkAdmin();

        $categories = PetCategory::withCount('pets')
            ->orderBy('name')
            ->paginate(10);

        return view('management.categories.index', compact('categories'));
    }

    // Form tambah kategori
    public function create()
    {
        $this->checkAdmin();

        return view('management.categories.create');
    }

    // Menyimpan kategori
    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:pet_categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah tersedia.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        PetCategory::create($validated);

        return redirect()
            ->route('management.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form edit
    public function edit(PetCategory $category)
    {
        $this->checkAdmin();

        return view('management.categories.edit', compact('category'));
    }

    // Update kategori
    public function update(Request $request, PetCategory $category)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:pet_categories,name,' . $category->id,
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori tersebut sudah tersedia.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $category->update($validated);

        return redirect()
            ->route('management.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Hapus kategori

    public function destroy(PetCategory $category)
    {
        $this->checkAdmin();

        // Periksa semua hewan, termasuk yang sudah soft delete.
        $hasPets = $category->pets()
            ->withTrashed()
            ->exists();

        // Cegah penghapusan kategori jika masih digunakan.
        if ($hasPets) {
            return redirect()
                ->route('management.categories.index')
                ->with(
                    'error',
                    'Kategori tidak dapat dihapus karena masih terhubung dengan data hewan. Pindahkan hewan ke kategori lain terlebih dahulu.'
                );
        }

        // Hapus kategori jika benar-benar tidak digunakan.
        $category->delete();

        return redirect()
            ->route('management.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

}
