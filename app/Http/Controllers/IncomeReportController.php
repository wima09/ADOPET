<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\GroomingRequest;
use App\Models\ConsultationRequest;
use App\Models\Payment;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeReportController extends Controller
{
    public function index(Request $request)
    {
        $role = Auth::user()->role;

        abort_unless(in_array($role, ['admin', 'shelter']), 403);

        $validated = $request->validate([
            'start_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
                'before_or_equal:today',
            ],
        ], [
            'start_date.before_or_equal' => 'Tanggal awal tidak boleh melebihi tanggal hari ini.',
            'end_date.before_or_equal' => 'Tanggal akhir tidak boleh melebihi tanggal hari ini.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->toDateString();

        $query = Payment::query()
            ->where('status', 'verified')
            ->whereNotNull('verified_at')
            ->whereBetween('verified_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        // Shelter hanya melihat transaksi miliknya sendiri.
        if ($role === 'shelter') {
            $shelter = Shelter::where('user_id', Auth::id())
                ->firstOrFail();

            $query->whereHasMorph(
                'payable',
                [
                    AdoptionApplication::class,
                    GroomingRequest::class,
                ],
                function ($payableQuery) use ($shelter) {
                    $payableQuery->where('shelter_id', $shelter->id);
                }
            );
        }

        $payments = $query
            ->with([
                'user',
                'payable' => function ($morphTo) {
                    $morphTo->morphWith([
                        AdoptionApplication::class => ['pet', 'shelter'],
                        GroomingRequest::class => ['pet', 'shelter'],
                        ConsultationRequest::class => ['doctor', 'pet'],
                    ]);
                },
            ])
            ->latest('verified_at')
            ->get();

        $totalIncome = $payments->sum('amount');
        $totalTransactions = $payments->count();

        $adoptionIncome = $payments
            ->where('payable_type', AdoptionApplication::class)
            ->sum('amount');

        $groomingIncome = $payments
            ->where('payable_type', GroomingRequest::class)
            ->sum('amount');

        $consultationIncome = $payments
            ->where('payable_type', ConsultationRequest::class)
            ->sum('amount');

        return view('reports.income', compact(
            'payments',
            'startDate',
            'endDate',
            'totalIncome',
            'totalTransactions',
            'adoptionIncome',
            'groomingIncome',
            'consultationIncome',
            'role'
        ));
    }
}
