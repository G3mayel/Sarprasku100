<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Student
use App\Http\Controllers\Student\ReportController;

// Admin
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
        return inertia('landingpage');
    });

// Auth routes
Route::get('/login',        [AuthController::class, 'create'])->name('login');
Route::post('/login',       [AuthController::class, 'store']);
Route::get('/admin/login',  [AuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'store']);
Route::post('/logout',      [AuthController::class, 'destroy'])->name('logout')->middleware('auth');

// -------------------------------------------------------
// STUDENT ROUTES
// -------------------------------------------------------
Route::middleware(['auth', 'level:student'])->group(function () {
    Route::get('/dashboard', function () {
        return inertia('students/dashboard', ['user' => auth()->user()]);
    })->name('dashboard');

    Route::get('/profile', function () {
        return inertia('students/profile', ['user' => auth()->user()]);
    })->name('profile');

    Route::get('/reports/create', function () {
        return inertia('students/report', [
            'user'       => auth()->user(),
            'categories' => \App\Models\Category::all(['id', 'category_name as name']),
        ]);
    });

    Route::post('/reports',  [ReportController::class, 'store']);
    Route::get('/history',   [ReportController::class, 'history']);
});

// -------------------------------------------------------
// ADMIN ROUTES
// -------------------------------------------------------
Route::middleware(['auth', 'level:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

    // BUG FIX: Route khusus updateStatus didefinisikan SEBELUM resource
    // agar tidak bentrok dengan resource route PUT /reports/{report}
    Route::put('/reports/{id}/updateStatus', [AdminReportController::class, 'updateStatus'])
        ->name('admin.reports.updateStatus');

    // Resource route untuk index & show (create/edit/destroy bisa diaktifkan sesuai kebutuhan)
    Route::resource('/reports',    AdminReportController::class)->only(['index', 'show']);
    Route::resource('/categories', CategoryController::class);
    Route::resource('/users',      UserController::class);
});
