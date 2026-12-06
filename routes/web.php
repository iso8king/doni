<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// ===== Publik (boleh dibuka tanpa login) =====
Route::get('/', function () {
    if (auth()->check() && in_array(auth()->user()->role, ['admin', 'resepsionis'])) {
        return redirect('/dashboard');
    }

    // Stored procedure MySQL tidak didukung SQLite, gunakan query biasa
    $kamars = collect(DB::table('kamar')->orderBy('nomor_kamar')->get());
    $checkin = request('checkin');
    $checkout = request('checkout');

    if ($checkin && $checkout && $checkout > $checkin) {
        // 1. Kalau tamu nyari tanggal spesifik, saring kamar yang bentrok
        $kamars = $kamars->reject(
            fn ($k) => BookingController::bentrok($k->id_kamar, $checkin, $checkout)
        )->values();
    } else {
        // 2. Kalau tamu TIDAK nyari tanggal, cek status ketersediaan HARI INI secara dinamis
        $kamars = $kamars->map(function ($k) {
            $k->is_booked_today = BookingController::bentrok(
                $k->id_kamar, 
                today()->toDateString(), 
                today()->addDay()->toDateString()
            );
            return $k;
        });
    }

    return view('home', compact('kamars', 'checkin', 'checkout'));
})->name('home');

Route::get('/room/{id}', [RoomController::class, 'show'])->whereNumber('id');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // ===== Tamu =====
    Route::get('/booking', [BookingController::class, 'index']);
    Route::get('/booking/{id}', [BookingController::class, 'create'])->whereNumber('id');
    Route::post('/booking/{id}', [BookingController::class, 'store'])->whereNumber('id');
    Route::get('/booking/{id}/bayar', [BookingController::class, 'bayarForm'])->whereNumber('id');
    Route::post('/booking/{id}/bayar', [BookingController::class, 'uploadBukti'])->whereNumber('id');
    Route::post('/booking/{id}/batal', [BookingController::class, 'cancel'])->whereNumber('id');

    // ===== Admin + Resepsionis =====
    Route::middleware('can:staff')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard', [
                'kamarTersedia' => DB::table('kamar')->where('status', 'tersedia')->count(),
                'reservasiAktif' => DB::table('reservasi')->where('status', 'aktif')->count(),
                'menungguBayar' => DB::table('reservasi')->where('status', 'menunggu_bayar')->count(),
                'checkinHariIni' => DB::table('reservasi')->where('status', 'aktif')->where('checkin', today()->toDateString())->count(),
            ]);
        });

        Route::get('/pelanggan', [PelangganController::class, 'index']);
        Route::get('/pelanggan/create', [PelangganController::class, 'create']);
        Route::post('/pelanggan', [PelangganController::class, 'store']);
        Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->whereNumber('id');
        Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->whereNumber('id');
        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->whereNumber('id');

        Route::get('/reservasi', [ReservasiController::class, 'index']);
        Route::get('/reservasi/create', [ReservasiController::class, 'create']);
        Route::post('/reservasi', [ReservasiController::class, 'store']);
        Route::post('/reservasi/{id}/konfirmasi', [ReservasiController::class, 'confirm'])->whereNumber('id');
        Route::post('/reservasi/{id}/tolak', [ReservasiController::class, 'reject'])->whereNumber('id');
    });

    // ===== Khusus Admin =====
    Route::middleware('can:admin')->group(function () {
        Route::get('/kamar', [KamarController::class, 'index']);
        Route::get('/kamar/create', [KamarController::class, 'create']);
        Route::post('/kamar', [KamarController::class, 'store']);
        Route::get('/kamar/{id}/edit', [KamarController::class, 'edit'])->whereNumber('id');
        Route::put('/kamar/{id}', [KamarController::class, 'update'])->whereNumber('id');
        Route::delete('/kamar/{id}', [KamarController::class, 'destroy'])->whereNumber('id');

        Route::get('/laporan', [LaporanController::class, 'index']);
        Route::get('/laporan/create', [LaporanController::class, 'create']);
        Route::post('/laporan', [LaporanController::class, 'store']);
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf']);
        Route::get('/laporan/excel', [LaporanController::class, 'exportExcel']);
    });
});