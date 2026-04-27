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
        --warning: #f59e0b;
        --border: rgba(255, 255, 255, 0.05);
    }

    @keyframes fadeInSlide {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .admin-wrapper {
        animation: fadeInSlide 0.6s ease-out;
        color: var(--text-white);
    }

    .dashboard-header {
        margin-bottom: 25px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 15px;
    }

    /* INFO BOX (PENJELASAN APLIKASI) */
    .app-info-card {
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(30, 41, 59, 0.5) 100%);
        border: 1px solid var(--accent);
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 25px;
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .app-info-text h4 { color: var(--accent); margin-bottom: 5px; }
    .app-info-text p { font-size: 13.5px; color: var(--text-muted); line-height: 1.5; }

    .main-content-layout { display: flex; gap: 25px; }
    .left-area { flex: 2; display: flex; flex-direction: column; gap: 20px; }
    .right-area { flex: 1; display: flex; flex-direction: column; gap: 20px; position: sticky; top: 20px; height: max-content; }

    /* TABLE & GUIDE */
    .table-holder { background: var(--bg-panel); border-radius: 16px; overflow: hidden; border: 1px solid var(--border); }
    table { width: 100%; border-collapse: collapse; text-align: left; }
    th { background: rgba(0,0,0,0.15); padding: 15px 25px; color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
    td { padding: 15px 25px; border-bottom: 1px solid var(--border); font-size: 14px; }

    /* GUIDE BOX (PANDUAN PENGGUNAAN) */
    .guide-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px dashed var(--border);
        padding: 20px;
        border-radius: 16px;
        margin-top: 10px;
    }
    .guide-box h5 { font-size: 14px; margin-bottom: 10px; color: var(--text-white); display: flex; align-items: center; gap: 8px; }
    .guide-item { font-size: 12.5px; color: var(--text-muted); margin-bottom: 8px; display: flex; gap: 10px; }
    .guide-item span { color: var(--accent); font-weight: bold; }

    /* STATS */
    .stat-card-custom { background: var(--bg-panel); padding: 25px; border-radius: 16px; border: 1px solid var(--border); position: relative; overflow: hidden; }
    .stat-card-custom .value { font-size: 36px; font-weight: 800; display: block; }
    .warning-card { border-color: var(--warning); background: linear-gradient(135deg, var(--bg-panel) 0%, #1c1917 100%); }

    /* FILTER */
    .filter-container { background: var(--bg-panel); padding: 15px; border-radius: 16px; border: 1px solid var(--border); display: flex; gap: 10px; }
    .filter-input { background: var(--bg-inner); border: 1px solid var(--border); padding: 10px 15px; border-radius: 10px; color: white; font-size: 13px; outline: none; flex: 1; }
    .btn-action { background: var(--accent); color: white; border: none; padding: 0 20px; border-radius: 10px; font-weight: 700; cursor: pointer; }
</style>

<div class="admin-wrapper">
    
    <div class="dashboard-header">
        <h2>Pusat Kendali Admin</h2>
        <p>Sistem Informasi Inventaris Kantin SMKN 11 Malang</p>
    </div>

    <div class="app-info-card">
        <div style="font-size: 40px;">🚀</div>
        <div class="app-info-text">
            <h4>Tentang Aplikasi</h4>
            <p>
                Ini adalah platform manajemen logistik digital yang dirancang khusus untuk memantau sirkulasi barang di kantin sekolah secara <strong>real-time</strong>. 
                Aplikasi ini meminimalkan kesalahan pencatatan manual dan memberikan data akurat mengenai ketersediaan stok bahan makanan dan minuman setiap harinya.
            </p>
        </div>
    </div>

    <div class="main-content-layout">
        
        <div class="left-area">
            {{-- Form Search --}}
            @if(isset($items))
            <form action="{{ route('dashboard') }}" method="GET" class="filter-container">
                <input type="text" name="search" class="filter-input" placeholder="Cari nama barang..." value="{{ request('search') }}">
                <select name="category" class="filter-input" style="flex: 0.4;">
                    <option value="">Semua Kategori</option>
                    <option value="makanan" {{ request('category') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="minuman" {{ request('category') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                </select>
                <button type="submit" class="btn-action">Cari</button>
            </form>

            <div class="table-holder">
                <table>
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td><strong>{{ $item->nama_barang }}</strong></td>
                            <td style="color: var(--text-muted)">{{ $item->kategori }}</td>
                            <td>{{ $item->stok }} Unit</td>
                            <td>
                                @if($item->stok <= 5)
                                    <span style="color: var(--danger); font-weight: bold; font-size: 11px;">● KRITIS</span>
                                @else
                                    <span style="color: var(--success); font-weight: bold; font-size: 11px;">● AMAN</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" style="text-align: center; padding: 40px; color: var(--text-muted);">Data tidak tersedia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @endif

            <div class="guide-box">
                <h5>💡 Panduan Dashboard Admin</h5>
                <div class="guide-item"><span>1.</span> Pantau kolom <strong>Status</strong>; Segera lakukan re-stock jika muncul label merah (Kritis).</div>
                <div class="guide-item"><span>2.</span> Gunakan fitur <strong>Search & Filter</strong> untuk mencari barang secara spesifik tanpa harus melakukan scrolling manual.</div>
                <div class="guide-item"><span>3.</span> Periksa <strong>Statistik Harian</strong> di panel sebelah kanan untuk melihat volume barang yang masuk dan keluar hari ini.</div>
            </div>
        </div>

        <div class="right-area">
            <div class="stat-card-custom">
                <h3 style="font-size: 11px; color: var(--text-muted); letter-spacing: 1px; text-transform: uppercase;">Total Kapasitas Stok</h3>
                <span class="value" style="color: var(--accent)">{{ $totalStok }}</span>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 5px;">Tersebar di {{ $totalBarang }} jenis komoditas.</p>
            </div>

            <div style="display: flex; gap: 12px;">
                <div class="stat-card-custom" style="flex:1; padding: 15px;">
                    <h3 style="font-size: 10px; color: var(--success);">Masuk Hari Ini</h3>
                    <span class="value" style="font-size: 24px;">+{{ $masukHariIni }}</span>
                </div>
                <div class="stat-card-custom" style="flex:1; padding: 15px;">
                    <h3 style="font-size: 10px; color: var(--danger);">Keluar Hari Ini</h3>
                    <span class="value" style="font-size: 24px;">-{{ $keluarHariIni }}</span>
                </div>
            </div>

            <div class="stat-card-custom warning-card">
                <h3 style="font-size: 11px; color: var(--warning);">Perlu Re-Stock</h3>
                <span class="value" style="color: var(--warning)">{{ $stokMenipis }}</span>
                <p style="font-size: 12px; opacity: 0.7; margin-top: 5px;">Item dengan stok kritis (≤ 5 unit).</p>
            </div>

            <div style="padding: 15px; border-radius: 12px; border: 1px dashed var(--border); text-align: center; font-size: 11px; color: var(--text-muted);">
                Waktu Sistem: {{ date('H:i') }} WIB
            </div>
        </div>

    </div>
</div>
@endsection