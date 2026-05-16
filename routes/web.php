<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WorkerController;

Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'worker') return redirect()->route('worker.dashboard');
        return redirect()->route('citizen.dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/complaints/{complaint}/comments', [ComplaintController::class, 'addComment'])->name('complaints.comments.store');

    // Citizen Routes
    Route::middleware('role:citizen')->prefix('citizen')->name('citizen.')->group(function () {
        Route::get('/dashboard', [ComplaintController::class, 'index'])->name('dashboard');
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/complaints/{complaint}', [AdminController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{complaint}/verify', [AdminController::class, 'verify'])->name('complaints.verify');
        Route::post('/complaints/{complaint}/assign', [AdminController::class, 'assign'])->name('complaints.assign');
    });

    // Worker Routes
    Route::middleware('role:worker')->prefix('worker')->name('worker.')->group(function () {
        Route::get('/dashboard', [WorkerController::class, 'index'])->name('dashboard');
        Route::get('/complaints/{complaint}', [WorkerController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{complaint}/update-status', [WorkerController::class, 'updateStatus'])->name('complaints.update_status');
    });
});
