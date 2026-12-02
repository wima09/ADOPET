<?php

use App\Http\Controllers\AdoptionApplicationController;
use App\Http\Controllers\ConsultationRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorAvailabilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PetCategoryController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PetManagementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/adopsi', [PetController::class, 'index'])->name('adoption');
Route::get('/adopsi/{pet}', [PetController::class, 'show'])->name('pet.detail');
Route::view('/layanan', 'pages.services')->name('services');
Route::view('/tentang', 'pages.about')->name('about');

// Dashboard (isi berbeda untuk tiap role)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Katalog hewan
    Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
    Route::get('/pets/{pet}', [PetController::class, 'show'])->name('pets.show');

    // Manajemen hewan dan kategori
    Route::prefix('management')->name('management.')->group(function () {
        Route::resource('pets', PetManagementController::class)->except('show');
        Route::resource('categories', PetCategoryController::class)->except('show');
    });

    // Adopsi - Adopter
    Route::get('/adoptions', [AdoptionApplicationController::class, 'index'])->name('adoptions.index');
    Route::get('/adoptions/my', [AdoptionApplicationController::class, 'myApplications'])->name('adoptions.my');
    Route::get('/adoptions/my/{application}', [AdoptionApplicationController::class, 'showMyApplication'])->name('adoptions.my.show');
    Route::get('/pets/{pet}/adopt', [AdoptionApplicationController::class, 'create'])->name('adoptions.create');
    Route::post('/pets/{pet}/adopt', [AdoptionApplicationController::class, 'store'])->name('adoptions.store');

    // Adopsi - Shelter
    Route::get('/shelter/adoptions', [AdoptionApplicationController::class, 'shelterApplications'])->name('shelter.adoptions.index');
    Route::get('/shelter/adoptions/{application}', [AdoptionApplicationController::class, 'shelterShow'])->name('shelter.adoptions.show');
    Route::post('/shelter/adoptions/{application}/review', [AdoptionApplicationController::class, 'review'])->name('shelter.adoptions.review');

    // Jadwal Praktik Dokter
    Route::prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/availabilities', [DoctorAvailabilityController::class, 'index'])->name('availabilities.index');
        Route::post('/availabilities', [DoctorAvailabilityController::class, 'store'])->name('availabilities.store');
        Route::put('/availabilities/{availability}', [DoctorAvailabilityController::class, 'update'])->name('availabilities.update');
        Route::delete('/availabilities/{availability}', [DoctorAvailabilityController::class, 'destroy'])->name('availabilities.destroy');
    });

    // Konsultasi - Dokter dan Admin
    Route::get('/consultations', [ConsultationRequestController::class, 'index'])->name('consultations.index');
    Route::patch('/consultations/{consultation}/status', [ConsultationRequestController::class, 'updateStatus'])->name('consultations.status');

    // Konsultasi - Adopter
    Route::get('/consultations/create', [ConsultationRequestController::class, 'create'])->name('consultations.create');
    Route::get('/consultations/slots', [ConsultationRequestController::class, 'slots'])->name('consultations.slots');
    Route::post('/consultations', [ConsultationRequestController::class, 'store'])->name('consultations.store');
    Route::get('/consultations/my', [ConsultationRequestController::class, 'myRequests'])->name('consultations.my');
    Route::patch('/consultations/{consultation}/cancel', [ConsultationRequestController::class, 'cancel'])->name('consultations.cancel');
});

require __DIR__ . '/auth.php';