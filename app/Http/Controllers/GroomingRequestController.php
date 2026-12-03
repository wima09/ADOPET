<?php

namespace App\Http\Controllers;

use App\Models\GroomingRequest;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GroomingRequestController extends Controller
{
    // Form booking untuk adopter
    public function create()
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $pets = Pet::where('owner_id', Auth::id())
            ->orderBy('name')
            ->get();

        $shelters = Shelter::with('user')
            ->orderBy('name')
            ->get();

        return view('grooming.create', compact('pets', 'shelters'));
    }

    // Simpan booking dari adopter
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $validated = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'shelter_id' => ['required', 'exists:shelters,id'],
            'service_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'date_format:H:i'],
        ]);

        $pet = Pet::where('id', $validated['pet_id'])
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        GroomingRequest::create([
            'user_id' => Auth::id(),
            'shelter_id' => $validated['shelter_id'],
            'pet_id' => $pet->id,
            'service_name' => $validated['service_name'],
            'description' => $validated['description'] ?? null,
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('grooming.my')
            ->with('success', 'Booking Grooming berhasil dikirim.');
    }

    // Riwayat booking adopter
    public function myRequests()
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $requests = GroomingRequest::with(['pet', 'shelter'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('grooming.my', compact('requests'));
    }

    // Daftar booking untuk shelter
    public function index()
    {
        abort_unless(Auth::user()->role === 'shelter', 403);

        $shelter = Shelter::where('user_id', Auth::id())
            ->firstOrFail();

        $requests = GroomingRequest::with(['pet', 'user', 'payments'])
            ->where('shelter_id', $shelter->id)
            ->latest()
            ->paginate(10);

        return view('grooming.index', compact('requests'));
    }

    // Shelter menentukan harga Grooming
    public function setPrice(Request $request, GroomingRequest $grooming)
    {
        abort_unless(Auth::user()->role === 'shelter', 403);

        $shelter = Shelter::where('user_id', Auth::id())
            ->firstOrFail();

        abort_unless($grooming->shelter_id === $shelter->id, 403);
        abort_unless($grooming->status === 'pending', 403);

        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:100000000'],
            'shelter_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $grooming->update([
            'amount' => $validated['amount'],
            'shelter_notes' => $validated['shelter_notes'] ?? null,
            'status' => 'priced',
        ]);

        return back()->with('success', 'Harga Grooming berhasil ditentukan.');
    }

    // Adopter menyetujui harga dan membuat tagihan pembayaran
    public function acceptPrice(GroomingRequest $grooming)
    {
        abort_unless(
            Auth::user()->role === 'adopter'
                && $grooming->user_id === Auth::id(),
            403
        );

        abort_unless(
            $grooming->status === 'priced' && $grooming->amount > 0,
            403
        );

        $payment = DB::transaction(function () use ($grooming) {
            $locked = GroomingRequest::whereKey($grooming->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $locked->user_id === Auth::id()
                    && $locked->status === 'priced'
                    && $locked->amount > 0,
                403
            );

            $existingPayment = $locked->payments()
                ->whereIn('status', ['pending', 'verified'])
                ->first();

            if ($existingPayment) {
                return $existingPayment;
            }

            $locked->update(['status' => 'approved']);

            return $locked->payments()->create([
                'user_id' => Auth::id(),
                'service_type' => 'grooming',
                'amount' => $locked->amount,
                'payment_method' => 'bank_transfer',
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('payments.show', $payment)
            ->with('success', 'Tagihan Grooming berhasil dibuat.');
    }

    // Shelter memperbarui status layanan
    public function updateStatus(Request $request, GroomingRequest $grooming)
    {
        abort_unless(Auth::user()->role === 'shelter', 403);

        $shelter = Shelter::where('user_id', Auth::id())
            ->firstOrFail();

        abort_unless($grooming->shelter_id === $shelter->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:completed,cancelled'],
        ]);

        if ($validated['status'] === 'completed') {
            abort_unless(
                $grooming->status === 'approved'
                    && $grooming->payments()->where('status', 'verified')->exists(),
                422,
                'Layanan hanya dapat diselesaikan setelah pembayaran diverifikasi.'
            );
        }

        if ($validated['status'] === 'cancelled') {
            abort_unless(
                in_array($grooming->status, ['pending', 'priced'], true),
                403
            );
        }

        $grooming->update(['status' => $validated['status']]);

        return back()->with('success', 'Status Grooming berhasil diperbarui.');
    }
}
