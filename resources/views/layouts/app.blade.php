<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Kantin - SMKN 11 Malang</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0f172a;       /* Slate 950 */
            --bg-sidebar: #1e293b;    /* Slate 800 */
            --accent: #6366f1;        /* Indigo */
            --text-white: #f8fafc;    /* Slate 50 */
            --text-muted: #94a3b8;    /* Slate 400 */
            --glass: rgba(30, 41, 59, 0.7);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            display: flex;
            /* Gradasi Halus agar tidak kaku */
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            color: var(--text-white);
            min-height: 100vh;
        }

        /* --- SIDEBAR GLASSMORPHISM --- */
        .sidebar {
            width: 260px;
            background: var(--glass);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            height: 100vh;
            padding: 30px 20px;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 40px;
            text-align: center;
            color: var(--accent);
            text-transform: uppercase;
        }

        .sidebar-menu {
            flex: 1;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: var(--text-muted);
            padding: 12px 16px;
            margin-bottom: 8px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-white);
            transform: translateX(5px);
        }

        /* Navigasi Aktif */
        .sidebar a.active {
            background: var(--accent);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .sidebar hr {
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin: 20px 0;
        }

        /* --- CONTENT AREA --- */
        .content {
            flex: 1;
            padding: 30px 40px;
            overflow-y: auto;
        }

        /* --- TOPBAR MODERN (Tanpa Warna Putih) --- */
        .topbar {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 25px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 16px;
            backdrop-filter: blur(5px);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-info .name {
            font-weight: 700;
            font-size: 14px;
            display: block;
        }

        .user-info .role {
            font-size: 12px;
            color: var(--text-muted);
            background: rgba(255, 255, 255, 0.05);
            padding: 2px 8px;
            border-radius: 6px;
            text-transform: capitalize;
        }

        /* --- CARD STYLING --- */
        .card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Tombol Logout Khusus */
        .logout-btn {
            color: #fca5a5 !important;
        }
        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.1) !important;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>INVENTARIS</h2>

    <div class="sidebar-menu">
    @auth
        {{-- Menu dinamis berdasarkan role --}}
        @if(Auth::user()->role == 'admin')
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="/items" class="{{ request()->is('items*') ? 'active' : '' }}">Manajemen Barang</a>
            <a href="/laporan" class="{{ request()->is('laporan') ? 'active' : '' }}">Laporan Stok</a>
        @endif

        @if(Auth::user()->role == 'kasir')
            <a href="/kasir" class="{{ request()->is('kasir') ? 'active' : '' }}">Kasir (Barang Keluar)</a>
        @endif
    @endauth
    </div>

    <hr>
    
    <a href="/logout" class="logout-btn">Logout</a>
</div>

<div class="content">

    <div class="topbar">
        @auth
            <div class="user-profile">
                <div style="width: 35px; height: 35px; background: var(--accent); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="user-info">
                    <span class="name">{{ Auth::user()->name }}</span>
                    <span class="role">{{ Auth::user()->role }}</span>
                </div>
            </div>
            <div style="font-size: 12px; color: var(--text-muted);">
                {{ date('D, d M Y') }}
            </div>
        @endauth
    </div>

    <div class="main-content-area">
        @yield('content')
    </div>

</div>

</body>
</html>