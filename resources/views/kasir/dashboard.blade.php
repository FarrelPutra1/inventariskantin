@extends('layouts.app')

@section('content')

<style>
    :root {
        --bg-dark: #0f172a;
        --bg-panel: #1e293b;
        --text-white: #f8fafc;
        --text-muted: #94a3b8;
        --accent: #6366f1;
        --danger: #ef4444;
        --border: rgba(255, 255, 255, 0.05);
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dashboard-container {
        padding: 40px;
        background-color: var(--bg-dark);
        min-height: 100vh;
        color: var(--text-white);
        animation: slideUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .welcome-banner {
        background: linear-gradient(135deg, var(--bg-panel) 0%, #111827 100%);
        padding: 30px;
        border-radius: 20px;
        border: 1px solid var(--border);
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .welcome-banner h2 {
        font-size: 24px;
        margin-bottom: 10px;
        letter-spacing: -0.5px;
    }

    .app-description {
        color: var(--text-muted);
        font-size: 14px;
        line-height: 1.6;
        max-width: 800px;
    }

    .table-card {
        background: var(--bg-panel);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--border);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: rgba(0, 0, 0, 0.2);
        padding: 20px;
        text-align: left;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
    }

    td {
        padding: 20px;
        border-bottom: 1px solid var(--border);
        font-size: 15px;
    }

    tr:hover {
        background: rgba(255, 255, 255, 0.02);
        transition: 0.3s;
    }

    .qty-input {
        background: var(--bg-dark);
        border: 1px solid var(--border);
        padding: 10px;
        border-radius: 8px;
        color: white;
        width: 70px;
        outline: none;
    }

    .btn-out {
        background: var(--danger);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-out:hover {
        background: #dc2626;
    }

    .alert {
        padding: 15px 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(34, 197, 94, 0.15);
        color: #86efac;
        border: 1px solid #22c55e;
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid #ef4444;
    }
</style>

<div class="dashboard-container">

    <div class="welcome-banner">
        <h2>Sistem Inventaris Barang - SMKN 11 Malang</h2>
        <p class="app-description">
            Aplikasi ini dirancang untuk mendigitalisasi pencatatan logistik bahan makanan.
            Petugas kasir dapat memantau stok secara real-time dan mencatat
            <strong>Barang Keluar</strong> agar sisa stok tetap akurat.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok Tersedia</th>
                    <th style="text-align: right;">Aksi Kurangi Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td><strong>{{ $item->nama_barang }}</strong></td>

                        <td>
                            <span style="color: {{ $item->stok < 10 ? '#fca5a5' : '#86efac' }}">
                                {{ $item->stok }} Unit
                            </span>
                        </td>

                        <td style="text-align: right;">
                            <form method="POST" action="/barang/keluar"
                                  style="display: inline-flex; gap: 10px; align-items: center;">
                                @csrf

                                <input type="hidden" name="item_id" value="{{ $item->id }}">

                                <input type="number"
                                       name="jumlah"
                                       class="qty-input"
                                       min="1"
                                       placeholder="0"
                                       required>

                                <button class="btn-out">Kurangi (-)</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center; padding:30px; color:var(--text-muted);">
                            Tidak ada data barang
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
    console.log("Sistem Kasir: stok dikurangi otomatis saat barang keluar");
</script>

@endsection