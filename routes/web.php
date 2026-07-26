<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdministratorController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AsistendokterController;
use App\Http\Controllers\AssignTimmedisController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenilaianuserController;
use App\Http\Controllers\RekamMedikController;
use App\Http\Controllers\StaffadministrasiController;
use App\Http\Controllers\ProfileController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::redirect('/', '/login');
Route::get('/login', [AdminController::class, 'login'])->name('login');
Route::post('/login', [AdminController::class, 'prosesLogin'])->name('prosesLogin');
Route::get('/unauthorized', [AdminController::class, 'unauthorized'])->name('unauthorized');
Route::get('/logout', [AdminController::class, 'login'])->name('logout');

Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');

Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
Route::post('/dokter', [DokterController::class, 'store'])->name('dokter.store');
Route::put('/dokter/{id}', [DokterController::class, 'update'])->name('dokter.update');
Route::delete('/dokter/{id}', [DokterController::class, 'destroy'])->name('dokter.destroy');

Route::get('/asistendokter', [AsistendokterController::class, 'index'])->name('asistendokter.index');
Route::post('/asistendokter', [AsistendokterController::class, 'store'])->name('asistendokter.store');
Route::put('/asistendokter/{id}', [AsistendokterController::class, 'update'])->name('asistendokter.update');
Route::delete('/asistendokter/{id}', [AsistendokterController::class, 'destroy'])->name('asistendokter.destroy');


Route::post('/registrasi-pasien', [AsistendokterController::class, 'registrasiPasien'])->name('registrasiPasien');
Route::put('/pasien/{id}', [AsistendokterController::class, 'updatePasien'])->name('pasien.update');
Route::delete('/pasien/{id}', [AsistendokterController::class, 'hapusPasien'])->name('pasien.destroy');


Route::get('/staffadministrasi', [StaffadministrasiController::class, 'index'])->name('staffadministrasi.index');
Route::post('/staffadministrasi', [StaffadministrasiController::class, 'store'])->name('staffadministrasi.store');
Route::put('/staffadministrasi/{id}', [StaffadministrasiController::class, 'update'])->name('staffadministrasi.update');
Route::delete('/staffadministrasi/{id}', [StaffadministrasiController::class, 'destroy'])->name('staffadministrasi.destroy');

Route::get('/administrator', [AdministratorController::class, 'index'])->name('administrator.index');
Route::post('/administrator', [AdministratorController::class, 'store'])->name('administrator.store');
Route::put('/administrator/{id}', [AdministratorController::class, 'update'])->name('administrator.update');
Route::delete('/administrator/{id}', [AdministratorController::class, 'destroy'])->name('administrator.destroy');

Route::get('/rekammedik', [RekamMedikController::class, 'index'])->name('rekammedik.index');
Route::post('/rekammedik', [RekamMedikController::class, 'store'])->name('rekammedik.store');
Route::put('/rekammedik/{id}', [RekamMedikController::class, 'update'])->name('rekammedik.update');
Route::delete('/rekammedik/{id}', [RekamMedikController::class, 'destroy'])->name('rekammedik.destroy');

Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
Route::put('/obat/{id}', [ObatController::class, 'update'])->name('obat.update');
Route::delete('/obat/{id}', [ObatController::class, 'destroy'])->name('obat.destroy');

Route::get('/assign-timmedis', [AssignTimmedisController::class, 'index'])->name('assigntimmedis.index');
Route::get('/penilaianuser', [PenilaianuserController::class, 'index'])->name('penilaianuser.index');
Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');

Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
