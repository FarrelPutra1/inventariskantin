<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =======================
        // FILTER DATA ITEMS
        // =======================
        $search = $request->input('search');
        $category = $request->input('category');

        $query = Item::with('category');

        if ($search) {
            $query->where('nama_barang', 'like', "%{$search}%");
        }

        if ($category) {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('nama_kategori', $category);
            });
        }

        $items = $query->get();

        // =======================
        // STATISTIK ADMIN
        // =======================

        // total barang
        $totalBarang = Item::count();

        // total stok semua barang
        $totalStok = Item::sum('stok');

        // total kategori
        $totalKategori = Category::count();

        // stok menipis (<= 5)
        $stokMenipis = Item::where('stok', '<=', 5)->count();

        // =======================
        // TRANSAKSI HARI INI
        // =======================
        $today = Carbon::today();

        $masukHariIni = Transaction::where('jenis', 'masuk')
            ->whereDate('created_at', $today)
            ->sum('jumlah');

        $keluarHariIni = Transaction::where('jenis', 'keluar')
            ->whereDate('created_at', $today)
            ->sum('jumlah');

        // =======================
        // RETURN VIEW
        // =======================
        return view('admin.dashboard', compact(
            'items',
            'totalBarang',
            'totalStok',
            'totalKategori',
            'stokMenipis',
            'masukHariIni',
            'keluarHariIni'
        ));
    }
}