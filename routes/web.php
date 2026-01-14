<?php
// routes/web.php

use App\Http\Controllers\EventController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('events.index');
});

// Public routes
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // User registrations
    Route::post('/events/{event}/register', [RegistrationController::class, 'store'])
         ->name('events.register');
    Route::delete('/events/{event}/unregister', [RegistrationController::class, 'destroy'])
         ->name('events.unregister');
    Route::get('/my-registrations', [RegistrationController::class, 'myRegistrations'])
         ->name('registrations.my');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Events CRUD
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    
    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // All registrations
    Route::get('/registrations', [RegistrationController::class, 'allRegistrations'])
         ->name('registrations.all');
});

require __DIR__.'/auth.php';
