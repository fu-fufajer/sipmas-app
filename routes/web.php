<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;

Route::get('/', fn() => view('home'))->name('home');
Route::get('/login', fn() => view('login'))->name('login');
Route::get('/auth/google', [UserController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [UserController::class, 'handleGoogleCallback'])->name('google.callback');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Guest
Route::middleware('isGuest')->group(function () {
    Route::get('/login', fn() => view('login'))->name('login');
    Route::get('/signup', fn() => view('signup'))->name('signup');
    Route::post('/login', [UserController::class, 'login'])->name('login.auth');
    Route::post('/signup', [UserController::class, 'signup'])->name('signup.add');
});

// Admin
Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'indexAdmin'])->name('dashboard');

    // Kategori
    Route::prefix('/categories')->name('categories.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('delete');
        Route::get('/export', [CategoryController::class, 'export'])->name('export');
        Route::get('/trash', [CategoryController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CategoryController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [CategoryController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [CategoryController::class, 'datatables'])->name('datatables');
    });

    // Pengguna
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
    });

    // Laporan
    Route::prefix('/reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/create', [ReportController::class, 'create'])->name('create');
        Route::post('/store', [ReportController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ReportController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ReportController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ReportController::class, 'destroy'])->name('delete');
        Route::get('/export', [ReportController::class, 'export'])->name('export');
        Route::get('/trash', [ReportController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ReportController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ReportController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [ReportController::class, 'datatables'])->name('datatables');
    });
});

// Officer
Route::middleware('isOfficer')->prefix('officer')->name('officer.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'indexOfficer'])->name('dashboard');
    Route::get('/chart-pie', [DashboardController::class, 'chartPie'])->name('chartPie');
    Route::get('/chart-line', [DashboardController::class, 'chartLine'])->name('chartLine');

    // Response
    Route::prefix('/responses')->name('responses.')->group(function () {
        Route::get('/', [ResponseController::class, 'index'])->name('index');
        Route::get('/create/{id}', [ResponseController::class, 'create'])->name('create');
        Route::post('/store', [ResponseController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ResponseController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ResponseController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ResponseController::class, 'destroy'])->name('delete');
        Route::get('/export', [ResponseController::class, 'export'])->name('export');
        Route::get('/trash', [ResponseController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [ResponseController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ResponseController::class, 'deletePermanent'])->name('delete_permanent');
        Route::patch('/status{id}', [ResponseController::class,'status'])->name('status');
        Route::get('/datatables', [ResponseController::class, 'datatables'])->name('datatables');
    });

    Route::prefix('/complaint')->name('complaints.')->group(function () {
        Route::get('/', [ComplaintController::class, 'complaintIndex'])->name('index');
        Route::get('/edit/{id}', [ComplaintController::class, 'edit'])->name('edit');
        Route::get('/export', [ComplaintController::class, 'export'])->name('export');
        Route::patch('/status/{id}', [ComplaintController::class, 'status'])->name('status');
        Route::get('/datatables', [ComplaintController::class, 'datatables'])->name('datatables');
    });
});

// Citizen
Route::middleware('isCitizen')->name('citizen.')->group(function () {
    Route::get('/dashboard', [ComplaintController::class, 'index'])->name('dashboard');
    Route::get('/about', fn() => view('citizen.about'))->name('about');
    Route::get('/response', [ResponseController::class, 'response'])->name('response');

    // Komplain
    Route::prefix('/complaints')->name('complaints.')->group(function () {
        Route::post('/store', [ComplaintController::class, 'store'])->name('store');
    });
});
