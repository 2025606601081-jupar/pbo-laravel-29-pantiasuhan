<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationRecordController;
use App\Http\Controllers\FosterChildController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\LogisticsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\SponsorshipController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware(['auth', 'role:admin,manager,caregiver'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/reports', ReportController::class)->name('reports.index');

    Route::get('/children', [FosterChildController::class, 'index'])->name('children.index');
    Route::get('/children/{child}', [FosterChildController::class, 'show'])->whereNumber('child')->name('children.show');

    Route::get('/sponsors', [SponsorController::class, 'index'])->name('sponsors.index');
    Route::get('/sponsorships', [SponsorshipController::class, 'index'])->name('sponsorships.index');
    Route::get('/education', [EducationRecordController::class, 'index'])->name('education.index');
    Route::get('/health', [HealthRecordController::class, 'index'])->name('health.index');
    Route::get('/logistics', [LogisticsController::class, 'index'])->name('logistics.index');
});

Route::middleware(['auth', 'role:admin,manager'])->group(function (): void {
    Route::resource('children', FosterChildController::class)->except(['index', 'show']);
    Route::resource('sponsors', SponsorController::class)->except(['index', 'show']);
    Route::resource('education', EducationRecordController::class)->except(['index', 'show'])->parameters(['education' => 'education']);
    Route::resource('health', HealthRecordController::class)->except(['index', 'show'])->parameters(['health' => 'health']);

    Route::get('/sponsorships/create', [SponsorshipController::class, 'create'])->name('sponsorships.create');
    Route::post('/sponsorships', [SponsorshipController::class, 'store'])->name('sponsorships.store');
    Route::delete('/sponsorships/{sponsorship}', [SponsorshipController::class, 'destroy'])->name('sponsorships.destroy');

    Route::get('/logistics/items/create', [LogisticsController::class, 'createItem'])->name('logistics.items.create');
    Route::post('/logistics/items', [LogisticsController::class, 'storeItem'])->name('logistics.items.store');
    Route::get('/logistics/items/{item}/edit', [LogisticsController::class, 'editItem'])->name('logistics.items.edit');
    Route::put('/logistics/items/{item}', [LogisticsController::class, 'updateItem'])->name('logistics.items.update');
    Route::delete('/logistics/items/{item}', [LogisticsController::class, 'destroyItem'])->name('logistics.items.destroy');
    Route::get('/logistics/distributions/create', [LogisticsController::class, 'createDistribution'])->name('logistics.distributions.create');
    Route::post('/logistics/distributions', [LogisticsController::class, 'storeDistribution'])->name('logistics.distributions.store');
});
