<?php

namespace App\Http\Controllers;

use App\Models\GroomingService;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroomingServiceController extends Controller
{
    private function getShelter(): Shelter
    {
        return Shelter::where('user_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        abort_unless(Auth::user()->role === 'shelter', 403);

        $shelter = $this->getShelter();

        $services = GroomingService::where('shelter_id', $shelter->id)
            ->latest()
            ->get();

        return view('grooming.services', compact('services'));
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'shelter', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1', 'max:100000000'],
        ]);

        $shelter = $this->getShelter();

        GroomingService::create([
            'shelter_id' => $shelter->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Layanan Grooming berhasil ditambahkan.');
    }

    public function update(Request $request, GroomingService $service)
    {
        abort_unless(Auth::user()->role === 'shelter', 403);

        $shelter = $this->getShelter();

        abort_unless($service->shelter_id === $shelter->id, 403);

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
        abort_unless(Auth::user()->role === 'shelter', 403);

        $shelter = $this->getShelter();

        abort_unless($service->shelter_id === $shelter->id, 403);

        $service->delete();

        return back()->with('success', 'Layanan Grooming berhasil dihapus.');
    }
}