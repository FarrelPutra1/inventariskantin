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

    .form-wrapper {
        max-width: 600px;
        margin: 0 auto;
        background: var(--bg-panel);
        padding: 30px;
        border-radius: 16px;
        border: 1px solid var(--border);
        color: var(--text-white);
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-title {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .form-subtitle {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        margin-bottom: 6px;
        color: var(--text-muted);
    }

    .form-input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg-inner);
        color: white;
        outline: none;
        font-size: 14px;
    }

    .form-input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 1px var(--accent);
    }

    .form-select {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: var(--bg-inner);
        color: white;
        outline: none;
        font-size: 14px;
    }

    .form-select option {
        background: #0f172a;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: none;
        background: var(--accent);
        color: white;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-submit:hover {
        filter: brightness(1.2);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.2);
    }

    .btn-back {
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        color: var(--text-muted);
        font-size: 13px;
    }

    .btn-back:hover {
        color: white;
    }

</style>

<div class="form-wrapper">

    <a href="/items" class="btn-back">← Kembali ke daftar</a>

    <div class="form-title">Tambah Barang</div>
    <div class="form-subtitle">Isi data barang inventaris dengan lengkap</div>

    <form action="{{ url('/items') }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama_barang" class="form-input" placeholder="Contoh: Indomie Goreng" required>
        </div>

        <div class="form-group">
            <label class="form-label">Stok Minimum</label>
            <input type="number" name="stok_minimum" class="form-input" placeholder="Contoh: 10" required>
        </div>

        <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-submit">Simpan Barang</button>
    </form>
</div>

@endsection