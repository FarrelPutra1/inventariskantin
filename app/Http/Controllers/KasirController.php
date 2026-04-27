<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Item;
use App\Models\Transaction;

class KasirController extends Controller
{
    // ================= KASIR VIEW =================
    public function index()
    {
        $items = Item::all();
        return view('kasir.dashboard', compact('items'));
    }

    // ================= ADMIN: BARANG MASUK =================
    public function masuk(Request $request)
    {
        $item = Item::find($request->item_id);

        Transaction::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'jenis' => 'masuk',
            'jumlah' => $request->jumlah,
            'tanggal' => now(),
            'keterangan' => 'Barang masuk'
        ]);

        $item->stok += $request->jumlah;
        $item->save();

        return back()->with('success', 'Stok berhasil ditambahkan!');
    }

    // ================= KASIR: BARANG KELUAR =================
    public function keluar(Request $request)
    {
        $item = Item::find($request->item_id);

        if ($item->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak cukup!');
        }

        Transaction::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'jenis' => 'keluar',
            'jumlah' => $request->jumlah,
            'tanggal' => now(),
            'keterangan' => 'Barang keluar'
        ]);

        $item->stok -= $request->jumlah;
        $item->save();

        return back()->with('success', 'Barang berhasil dikeluarkan!');
    }
}