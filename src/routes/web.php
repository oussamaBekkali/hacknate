<?php
use App\Http\Controllers\{ApplicationController, AuthController, OfferController};
use Illuminate\Support\Facades\Route;
Route::get('/', [OfferController::class, 'index'])->name('offers.index');
Route::middleware('auth')->get('/offers/create', [OfferController::class, 'create'])->name('offers.create');
Route::get('/offers/{offer}', [OfferController::class, 'show'])->name('offers.show');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ApplicationController::class, 'dashboard'])->name('dashboard');
    Route::post('/offers/{offer}/apply', [ApplicationController::class, 'store'])->name('apply');
    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');
    Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::get('/offers/{offer}/edit', [OfferController::class, 'edit'])->name('offers.edit');
    Route::put('/offers/{offer}', [OfferController::class, 'update'])->name('offers.update');
    Route::delete('/offers/{offer}', [OfferController::class, 'destroy'])->name('offers.destroy');
});
