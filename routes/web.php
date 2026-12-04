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
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\GroomingRequestController;
use App\Http\Controllers\GroomingServiceController;
use App\Http\Controllers\IncomeReportController;
use App\Http\Controllers\Admin\PaymentSettingController;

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


    // Riwayat pembayaran adopter
    Route::get('/payments/history', [PaymentController::class, 'history'])
        ->name('payments.history');

    // Cetak bukti pembayaran PDF
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])
        ->name('payments.receipt');

    Route::get('/payments/{payment}', [PaymentController::class, 'show'])
        ->name('payments.show');

    Route::post('/payments/{payment}/proof', [PaymentController::class, 'uploadProof'])
        ->name('payments.proof');

    // Pembayaran - Admin
    Route::get('/admin/payments', [PaymentController::class, 'index'])
        ->name('admin.payments.index');

    Route::patch('/admin/payments/{payment}/verify', [PaymentController::class, 'verify'])
        ->name('admin.payments.verify');

    // Pengaturan Barcode Pembayaran - Admin
    Route::get('/admin/payment-settings', [PaymentSettingController::class, 'index'])
        ->name('admin.payment-settings.index');

    Route::put('/admin/payment-settings', [PaymentSettingController::class, 'update'])
        ->name('admin.payment-settings.update');

    Route::delete('/admin/payment-settings', [PaymentSettingController::class, 'destroy'])
        ->name('admin.payment-settings.destroy');

    // Pembayaran - Shelter
    Route::get('/shelter/payments', [PaymentController::class, 'index'])
        ->name('shelter.payments.index');

    Route::patch('/shelter/payments/{payment}/verify', [PaymentController::class, 'verify'])
        ->name('shelter.payments.verify');

    // Grooming - Adopter
    Route::get('/grooming/create', [GroomingRequestController::class, 'create'])
        ->name('grooming.create');

    Route::post('/grooming', [GroomingRequestController::class, 'store'])
        ->name('grooming.store');

    Route::get('/grooming/my', [GroomingRequestController::class, 'myRequests'])
        ->name('grooming.my');

    Route::post('/grooming/{grooming}/accept-price', [GroomingRequestController::class, 'acceptPrice'])
        ->name('grooming.accept-price');

    // Grooming - Shelter
    Route::get('/shelter/grooming', [GroomingRequestController::class, 'index'])
        ->name('shelter.grooming.index');

    Route::patch('/shelter/grooming/{grooming}/price', [GroomingRequestController::class, 'setPrice'])
        ->name('shelter.grooming.price');

    Route::patch('/shelter/grooming/{grooming}/status', [GroomingRequestController::class, 'updateStatus'])
        ->name('shelter.grooming.status');

    // Kelola layanan Grooming - Admin
    Route::get('/admin/grooming-services', [GroomingServiceController::class, 'index'])
        ->name('admin.grooming-services.index');

    Route::post('/admin/grooming-services', [GroomingServiceController::class, 'store'])
        ->name('admin.grooming-services.store');

    Route::put('/admin/grooming-services/{service}', [GroomingServiceController::class, 'update'])
        ->name('admin.grooming-services.update');

    Route::delete('/admin/grooming-services/{service}', [GroomingServiceController::class, 'destroy'])
        ->name('admin.grooming-services.destroy');
        
    // Kelola layanan dan harga Grooming - Shelter
    Route::get('/shelter/grooming-services', [GroomingServiceController::class, 'index'])
        ->name('shelter.grooming-services.index');

    Route::post('/shelter/grooming-services', [GroomingServiceController::class, 'store'])
        ->name('shelter.grooming-services.store');

    Route::put('/shelter/grooming-services/{service}', [GroomingServiceController::class, 'update'])
        ->name('shelter.grooming-services.update');

    Route::delete('/shelter/grooming-services/{service}', [GroomingServiceController::class, 'destroy'])
        ->name('shelter.grooming-services.destroy');

    // Rekap penghasilan - Admin dan Shelter
    Route::get('/admin/reports/income', [IncomeReportController::class, 'index'])
        ->name('admin.reports.income');

    Route::get('/shelter/reports/income', [IncomeReportController::class, 'index'])
        ->name('shelter.reports.income');

    Route::patch('/grooming/{grooming}/cancel', [GroomingRequestController::class, 'cancel'])
        ->name('grooming.cancel');
    
    // Booking Grooming - Admin
    Route::get('/admin/grooming', [GroomingRequestController::class, 'index'])
        ->name('admin.grooming.index');

    Route::patch('/admin/grooming/{grooming}/status', [GroomingRequestController::class, 'updateStatus'])
        ->name('admin.grooming.status');

    Route::patch('/admin/grooming/{grooming}/cancel', [GroomingRequestController::class, 'adminCancel'])
        ->name('admin.grooming.cancel');

    Route::delete('/admin/grooming/{grooming}', [GroomingRequestController::class, 'adminDestroy'])
        ->name('admin.grooming.destroy');

    Route::patch(
        '/adoptions/{application}/cancel',
        [AdoptionApplicationController::class, 'cancel']
    )->name('adoptions.cancel');
});

require __DIR__ . '/auth.php';