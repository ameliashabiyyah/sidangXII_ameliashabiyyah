<?php
use App\Http\Controllers\WifiController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\m_b_p_sController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

// Route::get('/', function () {
//     return view('home.dashboard');
// });

route::get('/login', [LoginController::class, 'showLogin'])->name('login');
route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::middleware(['auth'])->group(function () {
    route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    // USER
    route::get('/user', [UserController::class, 'index'])->name('user.index');
    route::get('/user/tambah', [UserController::class, 'create'])->name('user.create');
    route::post('/user/simpan', [UserController::class, 'store'])->name('user.store');
    route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
    route::get('/user/hapus/{id}', [UserController::class, 'destroy'])->name('user.destroy');
     // MBPS
    route::get('/m_b_p_s', [m_b_p_sController::class, 'index'])->name('m_b_p_s.index');
    route::get('/m_b_p_s/tambah', [m_b_p_sController::class, 'create'])->name('m_b_p_s.create');
    route::post('/m_b_p_s/simpan', [m_b_p_sController::class, 'store'])->name('m_b_p_s.store');
    route::get('/m_b_p_s/edit/{id}', [m_b_p_sController::class, 'edit'])->name('m_b_p_s.edit');
    route::post('/m_b_p_s/update/{id}', [m_b_p_sController::class, 'update'])->name('m_b_p_s.update');
    // Pelanggan
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan/simpan', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::post('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::get('/pelanggan/hapus/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');


// cek wifi pelanggan
Route::get('/wifi/cek/{id}', [PelangganController::class, 'cekWifi'])->name('wifi.cek');


// Wifi
Route::get('/wifi/{id}', [WifiController::class, 'index'])->name('wifi.index'); 
Route::get('/wifi/tambah/{id}', [WifiController::class, 'create'])->name('wifi.create');
Route::post('/wifi/simpan', [WifiController::class, 'store'])->name('wifi.store');
Route::get('/wifi/edit/{id}', [WifiController::class, 'edit'])->name('wifi.edit');
Route::post('/wifi/update/{id}', [WifiController::class, 'update'])->name('wifi.update');
Route::get('/wifi/refresh/{id}', [WifiController::class, 'refresh'])->name('wifi.refresh');
Route::get('/wifi/nonaktif/{id}', [WifiController::class, 'nonaktif'])->name('wifi.nonaktif');
Route::get('/wifi/aktifkan/{id}', [WifiController::class, 'aktifkan'])->name('wifi.aktifkan');
    });