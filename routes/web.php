<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Models\Pelanggan;
use App\Models\Admin;
use App\Models\Layanan;
use App\Models\PaketLaundry;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaketLaundryController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ProfileController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Halaman Home
Route::get('/home', function () {
    $paketGuest = PaketLaundry::with(['layanan', 'gambar'])->get();

    $promoGuest = DB::table('promo')
        ->join(
            'paket_laundry',
            'promo.paket_id',
            '=',
            'paket_laundry.paket_id'
        )
        ->whereDate('promo.tanggal_mulai', '<=', now()->toDateString())
        ->whereDate('promo.tanggal_berakhir', '>=', now()->toDateString())
        ->select('promo.*', 'paket_laundry.nama_paket')
        ->get();

    return view('home', compact('paketGuest', 'promoGuest'));
});

// Contact Us
Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Login
Route::get('/login', [AuthController::class, 'index'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('auth.login');

// Login With Google
Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])
    ->middleware('guest')
    ->name('google.redirect');

Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
    ->middleware('guest')
    ->name('google.callback');

// Registrasi Pelanggan
Route::get('/register', [AuthController::class, 'registerIndex'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('auth.register');

// Lupa Password
Route::get('/forgot-password', [AuthController::class, 'forgotPasswordIndex'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordIndex'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

// Profil Pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::post('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});

// Pemesanan Laundry Pelanggan
Route::middleware(['auth', 'role:pelanggan'])
    ->prefix('pesanan')
    ->name('pesanan.')
    ->group(function () {

        Route::get('/', [TransaksiController::class, 'pesananIndex'])
            ->name('index');

        Route::get('/create', [TransaksiController::class, 'pesananCreate'])
            ->name('create');

        Route::post('/', [TransaksiController::class, 'pesananStore'])
            ->name('store');

        Route::get('/{id}', [TransaksiController::class, 'pesananShow'])
            ->name('show');
    });

// Dashboard dan CRUD Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', function () {
        $totalAdmin = Admin::count();
        $totalPelanggan = Pelanggan::count();
        $totalLayanan = Layanan::count();

        $dataPelanggan = Pelanggan::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAdmin',
            'totalPelanggan',
            'totalLayanan',
            'dataPelanggan'
        ));
    })->name('admin.dashboard');

    // CRUD Admin
    Route::resource('admin-data', AdminController::class)
        ->names('admin');

    // CRUD Pelanggan
    Route::resource('pelanggan', PelangganController::class);

    // CRUD Layanan
    Route::resource('layanan', LayananController::class);

    // CRUD User
    Route::resource('user', UserController::class);

    // CRUD Paket Laundry
    Route::resource('paket-laundry', PaketLaundryController::class)
        ->parameters(['paket-laundry' => 'id']);

    // CRUD Promo
    Route::resource('promo', PromoController::class)
        ->parameters(['promo' => 'id']);

    // Transaksi Laundry
Route::resource('transaksi', TransaksiController::class);
});
