<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Pet;
use App\Models\PetCategory;
use App\Models\AdoptionApplication;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PetCategoryController;
use App\Http\Controllers\AdoptionApplicationController;

Route::get('/', function () {
    $pets = Pet::with(['category', 'shelter'])
        ->where('status', 'tersedia')
        ->latest()
        ->take(3)
        ->get();

    $categories = PetCategory::withCount('pets')
        ->orderBy('name')
        ->get();

    return view('welcome', compact('pets', 'categories'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalPets' => Pet::count(),
        'totalCategories' => PetCategory::count(),
        'totalApplications' => AdoptionApplication::count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Pets
    Route::get('/pets', [PetController::class, 'index'])
        ->name('pets.index');

    Route::get('/pets/{pet}', [PetController::class, 'show'])
        ->name('pets.show');

    // Categories
    Route::resource('categories', PetCategoryController::class);

    // Adoption - Adopter
    Route::get('/adoptions', [AdoptionApplicationController::class, 'index'])
        ->name('adoptions.index');

    Route::get('/adoptions/my', [AdoptionApplicationController::class, 'myApplications'])
        ->name('adoptions.my');

    Route::get('/adoptions/my/{application}', [AdoptionApplicationController::class, 'showMyApplication'])
        ->name('adoptions.my.show');

    Route::get('/pets/{pet}/adopt', [AdoptionApplicationController::class, 'create'])
        ->name('adoptions.create');

    Route::post('/pets/{pet}/adopt', [AdoptionApplicationController::class, 'store'])
        ->name('adoptions.store');

    // Adoption - Shelter
    Route::get('/shelter/adoptions', [AdoptionApplicationController::class, 'shelterApplications'])
        ->name('shelter.adoptions.index');

    Route::get('/shelter/adoptions/{application}', [AdoptionApplicationController::class, 'shelterShow'])
        ->name('shelter.adoptions.show');

    Route::post('/shelter/adoptions/{application}/review', [AdoptionApplicationController::class, 'review'])
        ->name('shelter.adoptions.review');
});

require __DIR__.'/auth.php';