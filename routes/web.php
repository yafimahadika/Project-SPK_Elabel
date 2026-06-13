<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuzzyController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LiveScheduleController;
use App\Http\Controllers\MenuPageController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\TalentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/talents', [TalentController::class, 'index'])->name('talents.index');
    Route::post('/talents', [TalentController::class, 'store'])->name('talents.store');
    Route::put('/talents/{id}', [TalentController::class, 'update'])->name('talents.update');
    Route::delete('/talents/{id}', [TalentController::class, 'destroy'])->name('talents.destroy');
    Route::get('/jadwal-live', [LiveScheduleController::class, 'index'])->name('jadwal-live.index');
    Route::post('/jadwal-live', [LiveScheduleController::class, 'store'])->name('jadwal-live.store');
    Route::post('/jadwal-live/mingguan', [LiveScheduleController::class, 'storeWeek'])->name('jadwal-live.week.store');
    Route::delete('/jadwal-live/bulk', [LiveScheduleController::class, 'bulkDestroy'])->name('jadwal-live.bulk-destroy');
    Route::put('/jadwal-live/{id}', [LiveScheduleController::class, 'update'])->name('jadwal-live.update');
    Route::delete('/jadwal-live/{id}', [LiveScheduleController::class, 'destroy'])->name('jadwal-live.destroy');
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::post('/penilaian/upload', [PenilaianController::class, 'upload'])->name('penilaian.upload');
    Route::delete('/penilaian/bulk', [PenilaianController::class, 'bulkDestroy'])->name('penilaian.bulk-destroy');
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::post('/kriteria', [KriteriaController::class, 'store'])->name('kriteria.store');
    Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');
    Route::get('/proses-fuzzy', [FuzzyController::class, 'index'])->name('fuzzy.index');
    Route::post('/proses-fuzzy/process', [FuzzyController::class, 'process'])->name('fuzzy.process');
    Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::put('/pengguna/{user}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{user}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
});

Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/ranking', [OwnerController::class, 'ranking'])->name('ranking');
    Route::get('/laporan', [OwnerController::class, 'reports'])->name('reports');
    Route::get('/laporan/export', [OwnerController::class, 'exportReports'])->name('reports.export');
});
