<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EventController;
use App\Models\Evenement;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    $upcoming_events = Evenement::where('date_evenement', '>', now())
        ->where('statut', 'ouvert')
        ->orderBy('date_evenement', 'asc')
        ->take(3)
        ->get();
    return view('welcome', compact('upcoming_events'));
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Auth Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}', [EventController::class, 'show']);
    Route::post('/events/{id}/register', [EventController::class, 'register']);
    Route::post('/events/{id}/cancel', [EventController::class, 'cancel']);
    Route::post('/events/{id}/evaluate', [EvaluationController::class, 'store']);
    
    Route::get('/calendar', [CalendarController::class, 'index']);
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::get('/reports', [AdminController::class, 'reports']);
    Route::post('/reports/archive', [AdminController::class, 'archive'])->name('admin.archive');
    Route::get('/events/create', [EventController::class, 'create']);
    Route::post('/events', [EventController::class, 'store']);
});
