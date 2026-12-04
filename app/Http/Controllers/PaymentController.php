<?php

namespace App\Http\Controllers;

use App\Models\PaymentSetting;
use App\Models\AdoptionApplication;
use App\Models\GroomingRequest;
use App\Models\Payment;
use App\Models\Shelter;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    // Daftar pembayaran untuk admin dan shelter
    public function index()
    {
        $role = Auth::user()->role;

        abort_unless(in_array($role, ['admin', 'shelter']), 403);

        $query = Payment::query();

        if ($role === 'shelter') {
            $shelter = Shelter::where('user_id', Auth::id())
                ->firstOrFail();

            $query->whereHasMorph(
                'payable',
                [
                    AdoptionApplication::class,
                    GroomingRequest::class,
                ],
                function ($payableQuery, $type) use ($shelter) {
                    $payableQuery->where('shelter_id', $shelter->id);
                }
            );
        }

        $payments = $query->with([
            'user',
            'verifier',
            'payable' => function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    AdoptionApplication::class => ['pet'],
                    GroomingRequest::class => ['pet', 'user', 'shelter'],
                ]);
            },
        ])
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    // Detail pembayaran
    public function show(Payment $payment)
    {
        $role = Auth::user()->role;

        $isOwner = Auth::id() === $payment->user_id;
        $isAdmin = $role === 'admin';

        if (!$isOwner && !$isAdmin) {
            abort_unless($role === 'shelter', 403);
            $this->authorizeShelterPayment($payment);
        }

        $payment->load(['payable', 'user', 'verifier']);

        $paymentSetting = PaymentSetting::where('is_active', true)->first();

        return view('payments.show', compact('payment', 'paymentSetting'));
    }

    // Upload atau unggah ulang bukti transfer
    public function uploadProof(Request $request, Payment $payment)
    {
        abort_unless(
            Auth::check() &&
            Auth::user()->role === 'adopter' &&
            (int) Auth::id() === (int) $payment->user_id,
            403
        );

        abort_unless(
            in_array($payment->status, ['pending', 'rejected']),
            403
        );

        $request->validate([
            'proof' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        $oldProof = $payment->proof_path;

        $path = $request->file('proof')->store(
            'payment-proofs',
            'public'
        );

        if (!$path) {
            return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
        }

        $payment->update([
            'proof_path' => $path,
            'paid_at' => now(),
            'status' => 'pending',
            'verified_by' => null,
            'verified_at' => null,
            'admin_notes' => null,
        ]);

        if ($oldProof) {
            Storage::disk('public')->delete($oldProof);
        }

        return back()->with(
            'success',
            'Bukti pembayaran berhasil diunggah. Silakan tunggu verifikasi.'
        );
    }

    // Verifikasi pembayaran oleh admin atau shelter
    public function verify(Request $request, Payment $payment)
    {
        $role = Auth::user()->role;

        abort_unless(in_array($role, ['admin', 'shelter']), 403);

        if ($role === 'shelter') {
            $this->authorizeShelterPayment($payment);
        }

        abort_unless($payment->status === 'pending', 403);

        $validated = $request->validate([
            'status' => ['required', 'in:verified,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === 'verified') {
            abort_unless(
                $payment->proof_path,
                422,
                'Bukti pembayaran belum tersedia.'
            );
        }

        DB::transaction(function () use ($payment, $validated, $role) {
            $lockedPayment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($lockedPayment->status === 'pending', 403);

            if ($role === 'shelter') {
                $this->authorizeShelterPayment($lockedPayment);
            }

            $lockedPayment->load('payable');

            // Proses pembayaran adopsi
            if (
                $validated['status'] === 'verified' &&
                $lockedPayment->payable_type === AdoptionApplication::class
            ) {
                $application = AdoptionApplication::whereKey(
                    $lockedPayment->payable_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $application->status === 'approved',
                    422,
                    'Pengajuan adopsi belum disetujui.'
                );

                $pet = $application->pet()
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $pet->status === 'proses_adopsi',
                    422,
                    'Status hewan tidak sesuai untuk verifikasi pembayaran.'
                );

                $pet->update([
                    'status' => 'diadopsi',
                    'owner_id' => $application->adopter_id,
                ]);
            }

            // Proses pembayaran grooming
            if (
                $validated['status'] === 'verified' &&
                $lockedPayment->payable_type === GroomingRequest::class
            ) {
                $grooming = GroomingRequest::whereKey(
                    $lockedPayment->payable_id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                abort_unless(
                    $grooming->status === 'approved',
                    422,
                    'Booking Grooming belum disetujui adopter.'
                );

                abort_unless(
                    (int) $grooming->amount === (int) $lockedPayment->amount,
                    422,
                    'Jumlah pembayaran tidak sesuai dengan harga Grooming.'
                );
            }

            $lockedPayment->update([
                'status' => $validated['status'],
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);
        });

        $message = $validated['status'] === 'verified'
            ? 'Pembayaran berhasil diverifikasi.'
            : 'Pembayaran ditolak. Adopter dapat mengunggah ulang bukti pembayaran.';

        return back()->with('success', $message);
    }


    // Riwayat pembayaran khusus adopter
    public function history()
    {
        abort_unless(Auth::user()->role === 'adopter', 403);

        $payments = Payment::where('user_id', Auth::id())
            ->with([
                'payable' => function (MorphTo $morphTo) {
                    $morphTo->morphWith([
                        AdoptionApplication::class => ['pet'],
                        GroomingRequest::class => ['pet', 'shelter'],
                    ]);
                },
            ])
            ->latest()
            ->paginate(10);

        return view('payments.history', compact('payments'));
    }

    // Cetak bukti pembayaran PDF khusus adopter
    public function receipt(Payment $payment)
    {
        abort_unless(
            Auth::user()->role === 'adopter' &&
            (int) Auth::id() === (int) $payment->user_id,
            403
        );

        abort_unless(
            $payment->status === 'verified',
            403,
            'Bukti pembayaran hanya tersedia setelah pembayaran diverifikasi.'
        );

        $payment->load([
            'user',
            'verifier',
            'payable' => function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    AdoptionApplication::class => ['pet'],
                    GroomingRequest::class => ['pet', 'shelter'],
                ]);
            },
        ]);

        $pdf = Pdf::loadView('payments.receipt', compact('payment'))
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'Bukti-Pembayaran-ADOPET-' . $payment->id . '.pdf'
        );
    }


    // Memastikan shelter hanya mengakses pembayaran miliknya
    private function authorizeShelterPayment(Payment $payment): void
    {
        abort_unless(
            in_array($payment->payable_type, [
                AdoptionApplication::class,
                GroomingRequest::class,
            ]),
            403
        );

        $shelter = Shelter::where('user_id', Auth::id())
            ->firstOrFail();

        if ($payment->payable_type === AdoptionApplication::class) {
            $application = AdoptionApplication::findOrFail(
                $payment->payable_id
            );

            abort_unless(
                $application->shelter_id === $shelter->id,
                403
            );
        }

        if ($payment->payable_type === GroomingRequest::class) {
            $grooming = GroomingRequest::findOrFail(
                $payment->payable_id
            );

            abort_unless(
                $grooming->shelter_id === $shelter->id,
                403
            );
        }
    }
}
