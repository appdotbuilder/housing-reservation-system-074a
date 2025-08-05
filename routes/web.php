<?php

use App\Http\Controllers\HousingController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

// Housing System Routes
Route::get('/', [HousingController::class, 'index'])->name('home');
Route::get('/housing/{id}', [HousingController::class, 'show'])->name('housing.show');
Route::post('/housing/reserve', [HousingController::class, 'store'])->name('housing.reserve');
Route::post('/api/available-time-slots', [HousingController::class, 'store'])->name('api.time-slots');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
