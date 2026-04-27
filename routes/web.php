<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\LaporanController;

use App\Models\Item;
use App\Models\Transaction;

// ================= REDIRECT =================
Route::redirect('/', '/login');

// ================= HOME REDIRECT =================
Route::get('/home', function () {
    if (Auth::check()) {
        return Auth::user()->role == 'admin'
            ? redirect('/dashboard')
            : redirect('/kasir');
    }
    return redirect('/login');
});

// ================= AUTH =================
Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout']);

// ================= PROTECTED =================
Route::middleware('auth')->group(function () {

    // ================= ADMIN =================
    Route::middleware('role:admin')->group(function () {

        // 🔥 DASHBOARD STATISTIK (TIDAK DIUBAH)
        Route::get('/dashboard', function () {

            $totalBarang = Item::count();
            $totalStok = Item::sum('stok');

            $masukHariIni = Transaction::where('jenis', 'masuk')
                ->whereDate('tanggal', now())
                ->sum('jumlah');

            $keluarHariIni = Transaction::where('jenis', 'keluar')
                ->whereDate('tanggal', now())
                ->sum('jumlah');

            $stokMenipis = Item::where('stok', '<=', 5)->count();

            return view('admin.dashboard', compact(
                'totalBarang',
                'totalStok',
                'masukHariIni',
                'keluarHariIni',
                'stokMenipis'
            ));
        });

        // ================= CRUD BARANG (FIXED ONLY STORE & UPDATE METHOD) =================
        Route::get('/items', [ItemController::class, 'index'])->name('items.index');
        Route::get('/items/create', [ItemController::class, 'create']);

        // ✅ FIX: POST HARUS KE /items (bukan /items/store)
        Route::post('/items', [ItemController::class, 'store']);

        Route::get('/items/edit/{id}', [ItemController::class, 'edit']);

        // ✅ FIX: lebih benar pakai PUT
        Route::put('/items/update/{id}', [ItemController::class, 'update'])
        ->name('items.update');

        Route::get('/items/delete/{id}', [ItemController::class, 'destroy']);

        // ================= BARANG MASUK =================
        Route::post('/barang/masuk', [KasirController::class, 'masuk']);

        // ================= RIWAYAT =================
        Route::get('/transactions', [TransactionController::class, 'index']);
    });

    // ================= KASIR =================
    Route::middleware('role:kasir')->group(function () {

        Route::get('/kasir', [KasirController::class, 'index']);

        // ================= BARANG KELUAR =================
        Route::post('/barang/keluar', [KasirController::class, 'keluar']);
    });

});

// ================= LAPORAN =================
Route::get('/laporan', [LaporanController::class, 'index']);
Route::get('/laporan/download', [LaporanController::class, 'download']);