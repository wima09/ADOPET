<?php

namespace App\Http\Controllers;

use App\Models\AdoptionApplication;
use App\Models\ConsultationRequest;
use App\Models\DoctorAvailability;
use App\Models\Pet;
use App\Models\PetCategory;
use App\Models\Shelter;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = match ($user->role) {
            'admin' => $this->admin(),
            'shelter' => $this->shelter($user->id),
            'doctor' => $this->doctor($user->id),
            default => $this->adopter($user),
        };

        return view('dashboard', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | Admin: memantau seluruh sistem
    |--------------------------------------------------------------------------
    */

    private function admin(): array
    {
        $totalPets = Pet::count();
        $availablePets = Pet::where('status', 'tersedia')->count();
        $adoptedPets = Pet::where('status', 'diadopsi')->count();

        $totalApplications = AdoptionApplication::count();
        $pendingApplications = AdoptionApplication::where('status', 'pending')->count();
        $approvedApplications = AdoptionApplication::where('status', 'approved')->count();

        $totalConsultations = ConsultationRequest::count();
        $pendingConsultations = ConsultationRequest::where('status', 'pending')->count();

        $recentApplications = AdoptionApplication::with(['pet', 'shelter'])
            ->latest()
            ->take(5)
            ->get();

        return [
            'hero' => [
                'badge' => 'Panel Admin ADOPET',
                'title' => 'Pantau Seluruh',
                'highlight' => 'Aktivitas ADOPET.',
                'text' => 'Kelola data hewan, kategori, serta pantau pengajuan adopsi dan konsultasi dalam satu sistem terintegrasi.',
                'button_label' => 'Kelola Data Hewan',
                'button_url' => route('management.pets.index'),
            ],
            'cards' => [
                [
                    'icon' => '🐾',
                    'tag' => 'Data Hewan',
                    'label' => 'Hewan Tersedia',
                    'value' => $availablePets,
                    'unit' => 'Hewan',
                    'note' => "{$adoptedPets} sudah diadopsi · {$totalPets} total hewan",
                    'percent' => $this->percent($availablePets, $totalPets),
                ],
                [
                    'icon' => '📂',
                    'tag' => 'Klasifikasi',
                    'label' => 'Total Kategori',
                    'value' => PetCategory::count(),
                    'unit' => 'Kategori',
                    'note' => 'Jenis hewan yang terdaftar',
                    'percent' => null,
                ],
                [
                    'icon' => '📋',
                    'tag' => 'Adopsi',
                    'label' => 'Pengajuan Menunggu',
                    'value' => $pendingApplications,
                    'unit' => 'Pengajuan',
                    'note' => "{$approvedApplications} disetujui · {$totalApplications} total pengajuan",
                    'percent' => $this->percent($pendingApplications, $totalApplications),
                ],
                [
                    'icon' => '🩺',
                    'tag' => 'Konsultasi',
                    'label' => 'Konsultasi Menunggu',
                    'value' => $pendingConsultations,
                    'unit' => 'Konsultasi',
                    'note' => "{$totalConsultations} total konsultasi",
                    'percent' => $this->percent($pendingConsultations, $totalConsultations),
                ],
            ],
            'sections' => [
                [
                    'title' => 'Pengajuan Adopsi Terbaru',
                    'counts' => null,
                    'items' => $this->applicationItems($recentApplications, 'shelter.adoptions.show', false),
                    'link' => ['label' => 'Lihat semua', 'url' => route('shelter.adoptions.index')],
                    'empty' => 'Belum ada pengajuan adopsi.',
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Petugas shelter: hewan dan pengajuan di shelter miliknya
    |--------------------------------------------------------------------------
    */

    private function shelter(int $userId): array
    {
        $shelter = Shelter::where('user_id', $userId)->first();

        // Jika profil shelter belum ada, semua angka menjadi 0
        $shelterId = $shelter?->id ?? 0;

        $totalPets = Pet::where('shelter_id', $shelterId)->count();
        $availablePets = Pet::where('shelter_id', $shelterId)->where('status', 'tersedia')->count();
        $adoptedPets = Pet::where('shelter_id', $shelterId)->where('status', 'diadopsi')->count();

        $totalApplications = AdoptionApplication::where('shelter_id', $shelterId)->count();
        $pendingApplications = AdoptionApplication::where('shelter_id', $shelterId)
            ->where('status', 'pending')->count();
        $approvedApplications = AdoptionApplication::where('shelter_id', $shelterId)
            ->where('status', 'approved')->count();

        $recentApplications = AdoptionApplication::with(['pet', 'shelter'])
            ->where('shelter_id', $shelterId)
            ->latest()
            ->take(5)
            ->get();

        return [
            'hero' => [
                'badge' => $shelter ? $shelter->name : 'Petugas Shelter',
                'title' => 'Kelola Hewan dan',
                'highlight' => 'Adopsi di Shelter Anda.',
                'text' => 'Periksa pengajuan masuk dan pastikan setiap hewan menemukan rumah yang tepat.',
                'button_label' => 'Lihat Pengajuan Masuk',
                'button_url' => route('shelter.adoptions.index'),
            ],
            'cards' => [
                [
                    'icon' => '🐾',
                    'tag' => 'Data Hewan',
                    'label' => 'Hewan Tersedia',
                    'value' => $availablePets,
                    'unit' => 'Hewan',
                    'note' => "{$totalPets} total hewan di shelter",
                    'percent' => $this->percent($availablePets, $totalPets),
                ],
                [
                    'icon' => '🏡',
                    'tag' => 'Adopsi',
                    'label' => 'Sudah Diadopsi',
                    'value' => $adoptedPets,
                    'unit' => 'Hewan',
                    'note' => 'Hewan yang sudah mendapat rumah',
                    'percent' => $this->percent($adoptedPets, $totalPets),
                ],
                [
                    'icon' => '📋',
                    'tag' => 'Pengajuan',
                    'label' => 'Pengajuan Menunggu',
                    'value' => $pendingApplications,
                    'unit' => 'Pengajuan',
                    'note' => "{$approvedApplications} disetujui · {$totalApplications} total pengajuan",
                    'percent' => $this->percent($pendingApplications, $totalApplications),
                ],
            ],
            'sections' => [
                [
                    'title' => 'Pengajuan Masuk Terbaru',
                    'counts' => null,
                    'items' => $this->applicationItems($recentApplications, 'shelter.adoptions.show', false),
                    'link' => ['label' => 'Lihat semua', 'url' => route('shelter.adoptions.index')],
                    'empty' => 'Belum ada pengajuan masuk.',
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Dokter: konsultasi yang ditujukan kepadanya
    |--------------------------------------------------------------------------
    */

    private function doctor(int $doctorId): array
    {
        $totalConsultations = ConsultationRequest::where('doctor_id', $doctorId)->count();
        $pendingConsultations = ConsultationRequest::where('doctor_id', $doctorId)
            ->where('status', 'pending')->count();
        $approvedConsultations = ConsultationRequest::where('doctor_id', $doctorId)
            ->where('status', 'approved')->count();

        $activeSchedules = DoctorAvailability::where('doctor_id', $doctorId)
            ->where('is_active', true)->count();

        $recentConsultations = ConsultationRequest::with([
            'pet.category',
            'externalPet',
            'user',
        ])
            ->where('doctor_id', $doctorId)
            ->latest()
            ->take(5)
            ->get();

        return [
            'hero' => [
                'badge' => 'Panel Dokter ADOPET',
                'title' => 'Layani Konsultasi untuk',
                'highlight' => 'Hewan yang Membutuhkan.',
                'text' => 'Atur jadwal praktikmu agar adopter dapat memilih waktu konsultasi yang tersedia.',
                'button_label' => 'Atur Jadwal Praktik',
                'button_url' => route('doctor.availabilities.index'),
            ],
            'cards' => [
                [
                    'icon' => '🩺',
                    'tag' => 'Konsultasi',
                    'label' => 'Konsultasi Menunggu',
                    'value' => $pendingConsultations,
                    'unit' => 'Konsultasi',
                    'note' => "{$totalConsultations} total konsultasi",
                    'percent' => $this->percent($pendingConsultations, $totalConsultations),
                ],
                [
                    'icon' => '✅',
                    'tag' => 'Terjadwal',
                    'label' => 'Konsultasi Disetujui',
                    'value' => $approvedConsultations,
                    'unit' => 'Konsultasi',
                    'note' => 'Sudah dikonfirmasi',
                    'percent' => $this->percent($approvedConsultations, $totalConsultations),
                ],
                [
                    'icon' => '🗓️',
                    'tag' => 'Jadwal',
                    'label' => 'Jadwal Praktik Aktif',
                    'value' => $activeSchedules,
                    'unit' => 'Sesi / minggu',
                    'note' => 'Jadwal yang bisa dipilih adopter',
                    'percent' => null,
                ],
            ],
            'sections' => [
                [
                    'title' => 'Konsultasi Terbaru',
                    'counts' => null,
                    'items' => $this->consultationItems($recentConsultations, true),
                    'link' => ['label' => 'Atur jadwal', 'url' => route('doctor.availabilities.index')],
                    'empty' => 'Belum ada permintaan konsultasi.',
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Adopter: hanya pengajuan dan konsultasi miliknya sendiri
    |--------------------------------------------------------------------------
    */

    private function adopter(User $user): array
    {
        $applicationCounts = $user->adoptionApplications()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $consultationCounts = $user->consultationRequests()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentApplications = $user->adoptionApplications()
            ->with(['pet', 'shelter'])
            ->latest()
            ->take(5)
            ->get();

        $recentConsultations = $user->consultationRequests()
            ->with(['pet.category', 'externalPet', 'doctor'])
            ->latest()
            ->take(5)
            ->get();

        return [
            'hero' => [
                'badge' => 'Selamat Datang di ADOPET',
                'title' => 'Setiap Hewan Berhak',
                'highlight' => 'Mendapatkan Rumah.',
                'text' => 'Temukan hewan yang cocok denganmu, ajukan adopsi, dan pantau statusnya di sini.',
                'button_label' => 'Cari Hewan',
                'button_url' => route('pets.index'),
            ],
            'cards' => [],
            'sections' => [
                [
                    'title' => 'Pengajuan Adopsi Saya',
                    'counts' => [
                        'pending' => $applicationCounts->get('pending', 0),
                        'approved' => $applicationCounts->get('approved', 0),
                        'rejected' => $applicationCounts->get('rejected', 0),
                    ],
                    'items' => $this->applicationItems($recentApplications, 'adoptions.my.show', true),
                    'link' => ['label' => 'Lihat semua riwayat', 'url' => route('adoptions.my')],
                    'empty' => 'Kamu belum mengajukan adopsi. Mulai dari katalog hewan.',
                ],
                [
                    'title' => 'Konsultasi Saya',
                    'counts' => [
                        'pending' => $consultationCounts->get('pending', 0),
                        'approved' => $consultationCounts->get('approved', 0),
                        'rejected' => $consultationCounts->get('rejected', 0),
                    ],
                    'items' => $this->consultationItems($recentConsultations, false),
                    'link' => ['label' => 'Lihat semua riwayat', 'url' => route('consultations.my')],
                    'empty' => 'Kamu belum mengajukan konsultasi.',
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    private function percent(int $part, int $total): int
    {
        return $total > 0 ? (int) round($part / $total * 100) : 0;
    }

    private function applicationItems(Collection $applications, string $routeName, bool $forAdopter): array
    {
        return $applications->map(fn ($application) => [
            'title' => $application->pet->name ?? 'Hewan',
            'subtitle' => $forAdopter
                ? ($application->shelter->name ?? 'Shelter')
                : 'Pengaju: ' . $application->full_name,
            'date' => $application->created_at->format('d M Y'),
            'status' => $application->status,
            'url' => route($routeName, $application),
        ])->all();
    }

    private function consultationItems(Collection $consultations, bool $forDoctor): array
    {
        return $consultations->map(fn ($consultation) => [
            'title' => $consultation->pet
                ? $consultation->pet->name
                : ($consultation->externalPet->pet_name ?? 'Hewan tanpa nama'),

            'subtitle' => (
                $forDoctor
                    ? 'Pemilik: ' . ($consultation->user->name ?? '-')
                    : 'Dokter: ' . ($consultation->doctor->name ?? '-')
            ) . ' · Jenis: ' . (
                $consultation->pet?->category?->name
                ?? $consultation->externalPet?->pet_type
                ?? 'Tidak diketahui'
            ),

            'date' => $consultation->consultation_date->format('d M Y')
                . ' · ' . substr($consultation->consultation_time, 0, 5),

            'status' => $consultation->status,
            'url' => null,
        ])->all();
    }
}