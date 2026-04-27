@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg-panel: #1e293b;
        --bg-inner: #0f172a;
        --text-white: #f8fafc;
        --text-muted: #94a3b8;
        --accent: #6366f1;
        --success: #22c55e;
        --danger: #ef4444;
        --border: rgba(255, 255, 255, 0.05);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .master-wrapper {
        animation: fadeInUp 0.5s ease-out;
        color: var(--text-white);
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border);
    }

    .btn-add {
        background: var(--accent);
        color: white;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 14px;
        transition: 0.3s;
    }

    .btn-add:hover {
        filter: brightness(1.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
    }

    /* SEARCH & FILTER (PENGISI KEKOSONGAN) */
    .table-controls {
        background: var(--bg-panel);
        padding: 15px 25px;
        border-radius: 16px 16px 0 0;
        border: 1px solid var(--border);
        border-bottom: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .search-input {
        background: var(--bg-inner);
        border: 1px solid var(--border);
        padding: 10px 15px;
        border-radius: 10px;
        color: white;
        font-size: 13px;
        outline: none;
        width: 300px;
    }

    /* TABLE STYLING */
    .table-container {
        background: var(--bg-panel);
        border-radius: 0 0 16px 16px;
        border: 1px solid var(--border);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: rgba(0,0,0,0.2);
        padding: 15px 20px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
    }

    td {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border);
        font-size: 14px;
    }

    tr:hover { background: rgba(255, 255, 255, 0.02); }

    /* ACTION STYLING */
    .qty-box {
        background: var(--bg-inner);
        border: 1px solid var(--border);
        padding: 6px;
        border-radius: 8px;
        color: white;
        width: 60px;
        outline: none;
        text-align: center;
    }

    .btn-plus {
        background: var(--success);
        border: none;
        color: white;
        padding: 6px 12px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    .action-links a {
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        margin-right: 10px;
    }

    .link-edit { color: #38bdf8; }
    .link-delete { color: var(--danger); }

    .alert-msg {
        background: rgba(34, 197, 94, 0.1);
        border: 1px solid var(--success);
        color: #86efac;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
    }
</style>

<div class="master-wrapper">
    
    <div class="page-header">
        <div>
            <h2>Manajemen Data Barang</h2>
            <p style="color: var(--text-muted); font-size: 14px;">Kelola stok, limit minimum, dan pembaruan data inventaris.</p>
        </div>
        <a href="/items/create" class="btn-add">+ Tambah Barang Baru</a>
    </div>

    @if(session('success'))
        <div class="alert-msg">✅ {{ session('success') }}</div>
    @endif

    <div class="table-controls">
        <div style="font-weight: 700; font-size: 14px;">Daftar Inventaris</div>
        {{-- Search Placeholder agar tidak kosong --}}
        <form action="/items" method="GET">
            <input type="text" name="search" class="search-input" placeholder="Cari nama barang..." value="{{ request('search') }}">
        </form>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Min. Stok</th>
                    <th>Status</th>
                    <th>Update Stok</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td><strong>{{ $item->nama_barang }}</strong></td>
                    <td>
                        <span style="color: var(--text-muted)">{{ $item->category->nama_kategori ?? '-' }}</span>
                    </td>
                    <td>{{ $item->stok ?? 0 }}</td>
                    <td>{{ $item->stok_minimum ?? 0 }}</td>

                    <td>
                        @php
                            $stok = (int) ($item->stok ?? 0);
                            $min = (int) ($item->stok_minimum ?? 0);
                        @endphp

                        @if($stok <= $min)
                            <span style="color: var(--danger); font-weight: 800; font-size: 12px;">⚠ RE-STOCK</span>
                        @else
                            <span style="color: var(--success); font-weight: 800; font-size: 12px;">✔ AMAN</span>
                        @endif
                    </td>

                    <td>
                        <form method="POST" action="/barang/masuk" style="display: flex; gap: 5px;">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="number" name="jumlah" class="qty-box" min="1" placeholder="0" required>
                            <button class="btn-plus">+</button>
                        </form>
                    </td>

                    <td class="action-links" style="text-align: center;">
                        <a href="/items/edit/{{ $item->id }}" class="link-edit">Edit</a>
                        <a href="/items/delete/{{ $item->id }}" class="link-delete" onclick="return confirm('Yakin hapus barang ini?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Penjelasan tambahan di bawah tabel agar tidak sepi --}}
    <div style="margin-top: 25px; padding: 20px; border-radius: 16px; background: rgba(255,255,255,0.02); border: 1px dashed var(--border);">
        <h5 style="color: var(--text-muted); margin-bottom: 5px; font-size: 13px;">💡 Petunjuk Admin:</h5>
        <ul style="color: var(--text-muted); font-size: 12px; margin-left: 20px; line-height: 1.6;">
            <li>Gunakan tombol <strong>+</strong> untuk menambah stok masuk secara cepat tanpa masuk ke menu edit.</li>
            <li>Status <strong>RE-STOCK</strong> akan otomatis muncul jika stok sama dengan atau di bawah angka minimum.</li>
        </ul>
    </div>
</div>
@endsection