<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuzzyController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LiveScheduleController;
use App\Http\Controllers\MenuPageController;
use App\Http\Controllers\PenilaianController;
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

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/talents', [TalentController::class, 'index'])->middleware('auth')->name('talents.index');
Route::post('/talents', [TalentController::class, 'store'])->middleware('auth')->name('talents.store');
Route::put('/talents/{id}', [TalentController::class, 'update'])->middleware('auth')->name('talents.update');
Route::delete('/talents/{id}', [TalentController::class, 'destroy'])->middleware('auth')->name('talents.destroy');
Route::get('/jadwal-live', [LiveScheduleController::class, 'index'])->middleware('auth')->name('jadwal-live.index');
Route::post('/jadwal-live', [LiveScheduleController::class, 'store'])->middleware('auth')->name('jadwal-live.store');
Route::post('/jadwal-live/mingguan', [LiveScheduleController::class, 'storeWeek'])->middleware('auth')->name('jadwal-live.week.store');
Route::delete('/jadwal-live/bulk', [LiveScheduleController::class, 'bulkDestroy'])->middleware('auth')->name('jadwal-live.bulk-destroy');
Route::put('/jadwal-live/{id}', [LiveScheduleController::class, 'update'])->middleware('auth')->name('jadwal-live.update');
Route::delete('/jadwal-live/{id}', [LiveScheduleController::class, 'destroy'])->middleware('auth')->name('jadwal-live.destroy');
Route::get('/penilaian', [PenilaianController::class, 'index'])->middleware('auth')->name('penilaian.index');
Route::post('/penilaian/upload', [PenilaianController::class, 'upload'])->middleware('auth')->name('penilaian.upload');
Route::delete('/penilaian/bulk', [PenilaianController::class, 'bulkDestroy'])->middleware('auth')->name('penilaian.bulk-destroy');
Route::get('/kriteria', [KriteriaController::class, 'index'])->middleware('auth')->name('kriteria.index');
Route::post('/kriteria', [KriteriaController::class, 'store'])->middleware('auth')->name('kriteria.store');
Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->middleware('auth')->name('kriteria.update');
Route::delete('/kriteria/{id}', [KriteriaController::class, 'destroy'])->middleware('auth')->name('kriteria.destroy');
Route::get('/proses-fuzzy', [FuzzyController::class, 'index'])->middleware('auth')->name('fuzzy.index');
Route::post('/proses-fuzzy/process', [FuzzyController::class, 'process'])->middleware('auth')->name('fuzzy.process');
Route::get('/ranking', [RankingController::class, 'index'])->middleware('auth')->name('ranking.index');
Route::get('/laporan', [LaporanController::class, 'index'])->middleware('auth')->name('laporan.index');
Route::get('/laporan/export', [LaporanController::class, 'export'])->middleware('auth')->name('laporan.export');
Route::get('/pengguna', [MenuPageController::class, 'pengguna'])->middleware('auth')->name('pengguna.index');
