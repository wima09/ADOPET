<?php

namespace App\Http\Controllers;

use App\Models\GroomingService;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroomingServiceController extends Controller
{
    private function isAdmin(): bool
    {
        return Auth::user()->role === 'admin';
    }

    private function getShelter(): Shelter
    {
        return Shelter::where('user_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'shelter']), 403);

        $shelters = $this->isAdmin()
            ? Shelter::orderBy('name')->get()
            : collect();

        $services = $this->isAdmin()
            ? GroomingService::with('shelter')->latest()->get()
            : GroomingService::where('shelter_id', $this->getShelter()->id)
                ->with('shelter')
                ->latest()
                ->get();

        return view('grooming.services', compact('services', 'shelters'));
    }

    public function store(Request $request)
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'shelter']), 403);

        $validated = $request->validate([
            'shelter_id' => [$this->isAdmin() ? 'required' : 'nullable', 'exists:shelters,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1', 'max:100000000'],
        ]);

        $shelterId = $this->isAdmin()
            ? $validated['shelter_id']
            : $this->getShelter()->id;

        GroomingService::create([
            'shelter_id' => $shelterId,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Layanan Grooming berhasil ditambahkan.');
    }

    public function update(Request $request, GroomingService $service)
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'shelter']), 403);

        if (!$this->isAdmin()) {
            abort_unless($service->shelter_id === $this->getShelter()->id, 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1', 'max:100000000'],
            'is_active' => ['required', 'boolean'],
        ]);

        $service->update($validated);

        return back()->with('success', 'Layanan Grooming berhasil diperbarui.');
    }

    public function destroy(GroomingService $service)
    {
        abort_unless(in_array(Auth::user()->role, ['admin', 'shelter']), 403);

        if (!$this->isAdmin()) {
            abort_unless($service->shelter_id === $this->getShelter()->id, 403);
        }

        $service->delete();

        return back()->with('success', 'Layanan Grooming berhasil dihapus.');
    }
}
