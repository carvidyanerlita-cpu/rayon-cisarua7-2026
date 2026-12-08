<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PhotocopyController;
use App\Http\Controllers\PiketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PulangBarengController;
use App\Http\Controllers\SanctionEvidenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication dan Testing
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick-login');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Profil Saya & Ganti Password
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Absensi Piket
Route::prefix('piket')->name('piket.')->group(function () {
    Route::get('/', [PiketController::class, 'index'])->name('index');
    Route::get('/export-pdf', [PiketController::class, 'exportPdf'])->name('export-pdf');
    Route::post('/status', [PiketController::class, 'updateStatus'])->name('update-status');
    Route::post('/resolve-sanction/{member}', [PiketController::class, 'resolveSanction'])->name('resolve-sanction');
});

// Pulang Bareng
Route::prefix('pulang')->name('pulang.')->group(function () {
    Route::get('/', [PulangBarengController::class, 'index'])->name('index');
    Route::post('/join', [PulangBarengController::class, 'join'])->name('join');
    Route::post('/{id}/cancel', [PulangBarengController::class, 'cancel'])->name('cancel');
    Route::post('/comment', [PulangBarengController::class, 'storeComment'])->name('comment');
});

// Bimbingan Konseling
Route::prefix('bk')->name('bk.')->group(function () {
    Route::get('/', [BkController::class, 'index'])->name('index');
    Route::post('/article', [BkController::class, 'storeArticle'])->name('article.store');
    Route::post('/curhat', [BkController::class, 'storeCurhat'])->name('curhat.store');
    Route::post('/respond/{post}', [BkController::class, 'respondCurhat'])->name('curhat.respond');
    Route::delete('/{post}', [BkController::class, 'destroy'])->name('destroy');
});

// Data Anggota
Route::prefix('members')->name('members.')->middleware(['auth'])->group(function () {
    Route::get('/', [MemberController::class, 'index'])->name('index');
    Route::post('/', [MemberController::class, 'store'])->name('store');
    Route::put('/{member}', [MemberController::class, 'update'])->name('update');
    Route::delete('/{member}', [MemberController::class, 'destroy'])->name('destroy');
    Route::post('/{member}/toggle-sanction', [MemberController::class, 'toggleSanction'])->name('toggle-sanction');
    Route::post('/{member}/toggle-pkl', [MemberController::class, 'togglePkl'])->name('toggle-pkl');
});

// Fotokopi
Route::prefix('photocopy')->name('photocopy.')->group(function () {
    Route::get('/', [PhotocopyController::class, 'index'])->name('index');
    Route::post('/', [PhotocopyController::class, 'store'])->name('store');
    Route::delete('/{photocopy}', [PhotocopyController::class, 'destroy'])->name('destroy');
});

// Kas Rayon 
Route::prefix('kas')->name('kas.')->group(function () {
    Route::get('/', [KasController::class, 'index'])->name('index');
    Route::get('/export-pdf', [KasController::class, 'exportPdf'])->name('export-pdf');

    Route::middleware('auth')->group(function () {
        Route::post('/period', [KasController::class, 'storePeriod'])->name('period.store');
        Route::post('/payment', [KasController::class, 'storePayment'])->name('payment.store');
        Route::post('/expense', [KasController::class, 'storeExpense'])->name('expense.store');
        Route::delete('/expense/{id}', [KasController::class, 'destroyExpense'])->name('expense.destroy');
    });
});

// Prestasi Siswa
Route::prefix('prestasi')->name('prestasi.')->group(function () {
    Route::get('/', [AchievementController::class, 'index'])->name('index');

    Route::middleware('auth')->group(function () {
        Route::post('/', [AchievementController::class, 'store'])->name('store');
        Route::delete('/{achievement}', [AchievementController::class, 'destroy'])->name('destroy');
    });
});

// Inventaris
Route::prefix('inventaris')->name('inventaris.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::get('/export-pdf', [InventoryController::class, 'exportPdf'])->name('export-pdf');
    Route::post('/', [InventoryController::class, 'store'])->name('store');
    Route::post('/loan', [InventoryController::class, 'storeLoan'])->name('loan.store');
    Route::post('/return/{loan}', [InventoryController::class, 'returnLoan'])->name('loan.return');
});

// Bukti Sanksi
Route::post('/piket/evidence', [SanctionEvidenceController::class, 'store'])->name('piket.evidence.store');
Route::post('/piket/evidence/{evidence}/verify', [SanctionEvidenceController::class, 'verify'])->name('piket.evidence.verify');
Route::post('/photocopy/{photocopy}/review', [PhotocopyController::class, 'storeReview'])->name('photocopy.review.store');
