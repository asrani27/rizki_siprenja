<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BidangController;
use App\Http\Controllers\Admin\RenjaController;
use App\Http\Controllers\Admin\RenstraController;
use App\Http\Controllers\Admin\IndikatorController;
use App\Http\Controllers\Admin\SasaranController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Admin\LaporanController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/
// Guest routes - Login page
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // User management
        Route::resource('user', \App\Http\Controllers\Admin\UserController::class);
        
        // Bidang management
        Route::resource('bidang', \App\Http\Controllers\Admin\BidangController::class);
        
        // Renja management
        Route::resource('renja', \App\Http\Controllers\Admin\RenjaController::class);
        
        // Renstra management
        Route::resource('renstra', \App\Http\Controllers\Admin\RenstraController::class);
        
        // Indikator management
        Route::resource('indikator', \App\Http\Controllers\Admin\IndikatorController::class);
        
        // Sasaran management
        Route::resource('sasaran', \App\Http\Controllers\Admin\SasaranController::class);
        
        // Verifikasi management
        Route::resource('verifikasi', \App\Http\Controllers\Admin\VerifikasiController::class);
        
        // Laporan management
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-pdf-verifikasi', [LaporanController::class, 'exportPdfVerifikasi'])->name('laporan.exportPdfVerifikasi');
        Route::get('/laporan/export-pdf-renja', [LaporanController::class, 'exportPdfRenja'])->name('laporan.exportPdfRenja');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.exportPdf');
    });

    // Logout route
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');
});

// Custom logout route (GET for convenience)
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout.get');