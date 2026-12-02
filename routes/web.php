<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin only: create / edit / delete leads (declared first so /leads/create isn't read as /leads/{lead})
    Route::middleware('role:admin')->group(function () {
        Route::resource('leads', LeadController::class)->except(['index', 'show']);
    });

    // Admin + Sales (sales only see their assigned leads – enforced in controller/scope)
    Route::resource('leads', LeadController::class)->only(['index', 'show']);
    Route::patch('leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.status');

    // Follow-ups
    Route::get('follow-ups', [FollowUpController::class, 'upcoming'])->name('followups.upcoming');
    Route::post('leads/{lead}/follow-ups', [FollowUpController::class, 'store'])->name('followups.store');
    Route::patch('follow-ups/{followUp}/complete', [FollowUpController::class, 'complete'])->name('followups.complete');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');

    // Breeze profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
