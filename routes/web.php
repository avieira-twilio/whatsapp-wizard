<?php

use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\IsvDashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Root → login
Route::get('/', fn () => redirect()->route('login'));

// ── ISV area ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'isv'])->group(function () {
    Route::get('/dashboard', [IsvDashboardController::class, 'index'])->name('dashboard');
    Route::get('/wizard/{step?}', \App\Livewire\Wizard\WizardShell::class)->name('wizard');
    Route::get('/senders', [IsvDashboardController::class, 'senders'])->name('senders');
    Route::get('/templates', [IsvDashboardController::class, 'templates'])->name('templates');
});

// ── Admin area ────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/clients/{user}', [ClientController::class, 'show'])->name('clients.show');
    Route::post('/clients/{user}/impersonate', [ClientController::class, 'impersonate'])->name('clients.impersonate');
    Route::post('/stop-impersonating', [ClientController::class, 'stopImpersonating'])->name('stop-impersonating');
});

// ── Profile (Breeze default) ──────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
