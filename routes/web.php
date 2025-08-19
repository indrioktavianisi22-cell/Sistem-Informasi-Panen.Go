<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\LahanController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HasilpanenController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PengaduanController;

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

Route::get('/', function () {
    return redirect()->to('/login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/petani/cetak', [PetaniController::class, 'cetakPetani'])->name('petani.cetak');
Route::resource('petani', App\Http\Controllers\PetaniController::class);

Route::get('/lahan/cetak', [LahanController::class, 'cetakLahan'])->name('lahan.cetak');
Route::resource('lahan', App\Http\Controllers\LahanController::class);

Route::get('/historylahan', [HistoryController::class, 'index'])->name('historylahan.index');
Route::get('/historylahan/{kd_lahan}', [HistoryController::class, 'show'])->name('historylahan.show');

Route::get('/hasilpanen/cetak', [HasilpanenController::class, 'cetakhasilpanen'])->name('hasilpanen.cetak');
Route::resource('hasilpanen', App\Http\Controllers\HasilpanenController::class);

// informasi Konten
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi.index');

Route::get('/informasi/create', [InformasiController::class, 'create'])->name('informasi.create');
Route::post('/informasi', [InformasiController::class, 'store'])->name('informasi.store');

Route::get('/informasi/{id}/edit', [InformasiController::class, 'edit'])->name('informasi.edit');
Route::put('/informasi/{id}', [InformasiController::class, 'update'])->name('informasi.update');

Route::delete('/informasi/{id}', [InformasiController::class, 'destroy'])->name('informasi.destroy');
// informasi Konten

// monitoring
Route::get('/monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');

Route::get('/monitoring/create', [MonitoringController::class, 'create'])->name('monitoring.create');
Route::post('/monitoring', [MonitoringController::class, 'store'])->name('monitoring.store');

Route::get('/monitoring/{id}/edit', [MonitoringController::class, 'edit'])->name('monitoring.edit');
Route::put('/monitoring/{id}', [MonitoringController::class, 'update'])->name('monitoring.update');

Route::delete('/monitoring/{id}', [MonitoringController::class, 'destroy'])->name('monitoring.destroy');
// monitoring

// pengaduan
Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');

Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

Route::patch('/pengaduan/{id}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');

Route::get('/pengaduan/cetak', [PengaduanController::class, 'cetakpengaduan'])->name('pengaduan.cetak');
Route::resource('pengaduan', App\Http\Controllers\PengaduanController::class);
// pengaduan

Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

Route::get('/test', function () {
    return 'OK';
});






