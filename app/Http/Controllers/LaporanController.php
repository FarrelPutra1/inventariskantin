<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['item','user']);

        // 🔥 FILTER JENIS
        if ($request->jenis) {
            $query->where('jenis', $request->jenis);
        }

        // 🔥 FILTER TANGGAL
        if ($request->dari && $request->sampai) {
            $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
        }

        $transactions = $query->latest()->get();

        return view('admin.laporan.index', compact('transactions'));
    }

    public function download(Request $request)
{
    $query = Transaction::with(['item','user']);

    if ($request->jenis) {
        $query->where('jenis', $request->jenis);
    }

    if ($request->dari && $request->sampai) {
        $query->whereBetween('tanggal', [$request->dari, $request->sampai]);
    }

    $transactions = $query->latest()->get();

    $filename = "laporan-transaksi.csv";

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate",
        "Expires" => "0"
    ];

    $columns = ['Tanggal', 'Barang', 'Jenis', 'Jumlah', 'Petugas'];

    $callback = function() use ($transactions, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($transactions as $trx) {
            fputcsv($file, [
                \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i'),
                $trx->item->nama_barang ?? '-',
                strtoupper($trx->jenis),
                $trx->jumlah,
                $trx->user->name ?? '-'
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}