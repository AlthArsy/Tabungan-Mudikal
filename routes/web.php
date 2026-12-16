<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserpetugasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RekeningController;
use App\Http\Controllers\NasabahDashboardControllers;
use App\Http\Controllers\LogouteController;
use App\Http\Controllers\AdminController;

// login main admin
Route::get('/superAdmin', [AdminController::class, 'showLoginForm'])->name('super.login');
Route::post('/superAdmin', [AdminController::class, 'login'])->name('super.login.submit');

// login petugas
Route::get('/logpe', [UserpetugasController::class, 'showLoginForm'])->name('adminlogin');
Route::post('/logpe', [UserpetugasController::class, 'login'])->name('petugas.login.submit');

// login siswa dan Activasi Rek
Route::get('/', [RekeningController::class, 'LoginNas'])->name('nasalogin');
Route::post('/', [RekeningController::class, 'Naig'])->name('nasabah.login.submit');
Route::get('/aktivasi', [RekeningController::class, 'idex'])->name('input.reks');
Route::get('/aktivasi/cari-nis', [RekeningController::class, 'cariNis'])->name('aktivasi.cari_nis');
Route::post('/aktivasi', [RekeningController::class, 'plus'])->name('rekening.aktivasi.store');


// main 3 transaksi
Route::middleware('auth:admin,petugas,nasabah')->group(function () {
    Route::get('/transaksi/print/{kode_transaksi}', [TransaksiController::class, 'print'])->name('riwayat.print');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// // main 3 dashboard
// Route::middleware('auth:admin,petugas,nasabah')->group(function () {
// });

// main admin & petugas
Route::middleware('auth:admin,petugas')->group(function () {
    Route::get('/transaksi/input/cari-nis', [TransaksiController::class, 'cariNis'])->name('transaksi.cari_nis');
    Route::get('/transaksi/input', [TransaksiController::class, 'input'])->name('input.input_transaksi');
    Route::post('/transaksi/input', [TransaksiController::class, 'push'])->name('transaksi.push');
    Route::get('/transaksi', [TransaksiController::class, 'transaksi'])->name('data.data_transaksi');
    // print Data Transaksi
    Route::get('/transaksi/print/{kode_transaksi}/data', [TransaksiController::class, 'printData'])->name('riwayat.print.data');
});

// Admin Main
Route::middleware('auth:admin')->group(function () {
    //data siswa
    Route::get('/siswa', [SiswaController::class, 'siswa'])->name('data.data_siswa');
    Route::get('/siswa/input', [SiswaController::class, 'input'])->name('siswa.input_siswa');
    Route::post('/siswa/input', [SiswaController::class, 'push'])->name('siswa.push');
    Route::get('/siswa/import', [SiswaController::class, 'form'])->name('siswa.import.form');
    Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
    Route::get('/edit-siswa/{id_siswa}', [SiswaController::class,'edit'])->name('Ubah.siswa');
    Route::post('/edit-siswa/{id_siswa}', [SiswaController::class, 'update'])->name('update.siswa');
    Route::delete('/remove-siswa/{id_siswa}', [SiswaController::class, 'remove'])->name('Hapus.siswa');
    //Rekeninig
    Route::get('/rekening', [RekeningController::class, 'rekening'])->name('data.data_rekening');
    Route::get('/rekening/input', [RekeningController::class, 'input'])->name('input.input_rekening');
    Route::post('/rekening/input', [RekeningController::class, 'push'])->name('rekening.push');
    Route::get('/edit-rek/{id_rekening}', [RekeningController::class,'edit'])->name('Ubah.rek');
    Route::post('/edit-rek/{id_rekening}', [RekeningController::class, 'update'])->name('update.rek');
    Route::delete('/remove-rekening/{id_rekening}', [RekeningController::class, 'remove'])->name('Hapus.rek');
    Route::get('/aktivasi-rekening', [RekeningController::class, 'indec'])->name('input.input_rek');
    Route::get('/aktivasi-rekening/cari-nis', [RekeningController::class, 'cariNiss'])->name('aktivasi.cari_niss');
    Route::post('/aktivasi-rekening', [RekeningController::class, 'post'])->name('rekening.aktivasi.admin');
    //data petugas
    Route::get('/data-petugas', [UserpetugasController::class, 'petugas'])->name('data.data_petugas');
    Route::get('/data-petugas/input', [UserpetugasController::class, 'input'])->name('petugas.input');
    Route::post('/data-petugas/input', [UserpetugasController::class, 'tambah'])->name('petugas.tambah');
    Route::get('/edit-petugas/{id_user_petugas}', [UserpetugasController::class,'edit'])->name('Ubah.petugas');
    Route::post('/edit-petugas/{id_user_petugas}', [UserpetugasController::class, 'update'])->name('update.petugas');
    Route::delete('/remove-petugas/{id_user_petugas}', [UserpetugasController::class, 'remove'])->name('Hapus.petugas');
    //transaksi
    // Route::get('/admin-transaksi', [TransaksiController::class, 'transaksis'])->name('data.data_transaksis');
    Route::get('/edit-trasaksi/{id_trasaksi}', [TransaksiController::class,'edit'])->name('Ubah.trasaksi');
    Route::post('/edit-trasaksi/{id_trasaksi}', [TransaksiController::class, 'update'])->name('update.trasaksi');
    Route::delete('/remove-trasaksi/{id_trasaksi}', [TransaksiController::class, 'remove'])->name('Hapus.trasaksi');
    // profile
    Route::get('/profile-admin', [DashboardController::class, 'profils'])->name('admin.profil');
    Route::put('/profile-admin', [DashboardController::class, 'updateProfiles'])->name('admin.profil.update');
    //logout
    Route::post('/logout-admin', [LogouteController::class, 'logouts'])->name('admin.logout');
});

//main petugas
Route::middleware('auth:petugas')->group(function () {
    // profile
    Route::get('/profile-petugas', [DashboardController::class, 'profil'])->name('petugas.profil');
    Route::put('/profile-petugas', [DashboardController::class, 'updateProfile'])->name('petugas.profil.update');
    //logout
    Route::post('/logout-petugas', [LogouteController::class, 'logout'])->name('petugas.logout');
});

// main nasabah
Route::middleware('auth:nasabah')->group(function () {
    //transaksi
    Route::get('/riwayat', [TransaksiController::class, 'sistras'])->name('nasabah.riwayat');
    // profile
    Route::get('/profile-nasabah', [NasabahDashboardControllers::class, 'profil'])->name('nasabah.profil');
    Route::put('/profile-nasabah', [NasabahDashboardControllers::class, 'updateProfile'])->name('nasabah.profil.update');
    // logoute
    Route::post('/logout-nasabah', [LogouteController::class, 'logoute'])->name('nasabah.logout');
});

