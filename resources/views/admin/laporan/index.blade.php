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

    .report-wrapper {
        animation: fadeIn 0.5s ease-out;
        color: var(--text-white);
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

    /* STATS GRID */
    .report-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-box {
        background: var(--bg-panel);
        padding: 25px;
        border-radius: 20px;
        border: 1px solid var(--border);
        position: relative;
    }

    .stat-box span { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; }
    .stat-box h3 { font-size: 28px; margin-top: 8px; font-weight: 800; }

    /* CHART SECTION (Bikin Gak Kosong) */
    .chart-container {
        background: var(--bg-panel);
        padding: 25px;
        border-radius: 24px;
        border: 1px solid var(--border);
        margin-bottom: 30px;
        height: 300px;
    }

    /* FILTER BAR GLASSMORPHISM */
    .filter-section {
        background: rgba(30, 41, 59, 0.5);
        backdrop-filter: blur(10px);
        padding: 20px 25px;
        border-radius: 20px;
        border: 1px solid var(--border);
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
        margin-bottom: 25px;
    }

    .filter-group { display: flex; flex-direction: column; gap: 8px; }
    .filter-group label { font-size: 12px; font-weight: 700; color: var(--text-muted); }

    .input-custom {
        background: var(--bg-inner);
        border: 1px solid var(--border);
        padding: 10px 15px;
        border-radius: 10px;
        color: white;
        font-size: 14px;
        outline: none;
    }

    .btn-filter {
        background: var(--accent);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s;
    }

    /* TABLE */
    .table-container {
        background: var(--bg-panel);
        border-radius: 20px;
        border: 1px solid var(--border);
        overflow: hidden;
    }

    table { width: 100%; border-collapse: collapse; }
    th { background: rgba(0,0,0,0.2); padding: 18px 25px; text-align: left; font-size: 11px; color: var(--text-muted); text-transform: uppercase; }
    td { padding: 18px 25px; border-bottom: 1px solid var(--border); font-size: 14px; }

    .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; }
</style>

<div class="report-wrapper">
    
    <div style="margin-bottom: 30px;">
        <h2 style="font-size: 28px; font-weight: 800;">Laporan Transaksi Real-Time</h2>
        <p style="color: var(--text-muted);">Pantau sirkulasi masuk dan keluar barang secara mendalam.</p>
    </div>

    <div class="report-stats">
        <div class="stat-box" style="border-top: 4px solid var(--accent);">
            <span>Total Aktivitas</span>
            <h3>{{ $transactions->count() }} <small style="font-size: 14px; opacity: 0.5;">Logs</small></h3>
        </div>
        <div class="stat-box" style="border-top: 4px solid var(--success);">
            <span>Volume Masuk</span>
            <h3 style="color: var(--success);">+{{ $transactions->where('jenis', 'masuk')->sum('jumlah') }}</h3>
        </div>
        <div class="stat-box" style="border-top: 4px solid var(--danger);">
            <span>Volume Keluar</span>
            <h3 style="color: var(--danger);">-{{ $transactions->where('jenis', 'keluar')->sum('jumlah') }}</h3>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="transactionChart"></canvas>
    </div>

    <form method="GET" class="filter-section">
        <div class="filter-group">
            <label>Tipe Transaksi</label>
            <select name="jenis" class="input-custom" style="width: 150px;">
                <option value="">Semua</option>
                <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>
        <div class="filter-group">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" class="input-custom" value="{{ request('dari') }}">
        </div>
        <div class="filter-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" class="input-custom" value="{{ request('sampai') }}">
        </div>
        <button type="submit" class="btn-filter">Terapkan Filter</button>
        <a href="/laporan" class="input-custom" style="text-decoration:none; text-align:center; background: rgba(255,255,255,0.05);">Reset</a>

        <!-- 🔥 TAMBAHAN DOWNLOAD -->
        <a href="/laporan/download?jenis={{ request('jenis') }}&dari={{ request('dari') }}&sampai={{ request('sampai') }}" 
           target="_blank"
           class="btn-filter" 
           style="background:#22c55e; text-decoration:none;">
           Download
        </a>
    </form>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Waktu & Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Oleh Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr>
                    <td style="color: var(--accent); font-family: monospace;">{{ \Carbon\Carbon::parse($trx->tanggal)->format('d/m/Y H:i') }}</td>
                    <td><strong>{{ $trx->item->nama_barang ?? '-' }}</strong></td>
                    <td>
                        @if($trx->jenis == 'masuk')
                            <span class="badge" style="background: rgba(34, 197, 94, 0.1); color: var(--success);">↑ MASUK</span>
                        @else
                            <span class="badge" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">↓ KELUAR</span>
                        @endif
                    </td>
                    <td><span style="font-weight: 800;">{{ $trx->jumlah }}</span></td>
                    <td><small>{{ $trx->user->name ?? '-' }}</small></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; padding: 50px; color: var(--text-muted);">Belum ada data riwayat transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('transactionChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5', 'Day 6', 'Day 7'],
            datasets: [{
                label: 'Barang Masuk',
                data: [12, 19, 3, 5, 2, 3, 7],
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                fill: true,
                tension: 0.4
            }, {
                label: 'Barang Keluar',
                data: [8, 11, 5, 12, 9, 10, 5],
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: '#94a3b8', font: { family: 'Plus Jakarta Sans' } } }
            },
            scales: {
                y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
            }
        }
    });
</script>
@endsection