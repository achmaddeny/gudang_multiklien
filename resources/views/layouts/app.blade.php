<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gudang Multi-Klien') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
            transition: 0.3s;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #0F172A;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
            color: #fff;
            transition: 0.3s;
        }

        .sidebar .menu-title {
            font-size: 14px;
            text-transform: uppercase;
            opacity: 0.6;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: #CBD5E1;
            text-decoration: none;
            margin-bottom: 5px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #1E40AF;
            color: #fff;
        }

        .sidebar a.active {
            background: #3B82F6;
            color: #fff;
        }

        .sidebar a.dashboard-special {
            background: #3B82F6 !important;
            color: #fff !important;
        }

        .sidebar a.dashboard-special:hover {
            background: #1E40AF !important;
            color: #fff !important;
        }

        /* ================= TOPBAR ================= */
        .topbar {
            margin-left: 250px;
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            transition: 0.3s;
        }

        /* ================= CONTENT ================= */
        .content {
            margin-left: 250px;
            padding: 30px;
            transition: 0.3s;
        }

        .card-dashboard {
            background: #fff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        /* ================= DARK MODE ================= */
        body.dark {
            background-color: #121212;
            color: #eaeaea;
        }

        .sidebar.dark {
            background-color: #0D0D15;
            color: #fff;
        }

        .sidebar.dark a {
            color: #bfc2d4;
        }

        .sidebar.dark a.active,
        .sidebar.dark a:hover {
            background-color: #5A4DD8;
        }

        .topbar.dark {
            background-color: #1d1d1d;
            border-bottom-color: #333;
        }

        .card-dashboard.dark {
            background-color: #1e1e1e;
            color: #fff;
            box-shadow: 0 4px 20px rgba(255,255,255,0.03);
        }

        /* ================= DARK MODE TABLE FIX ================= */
        body.dark table {
            background-color: #1E1E1E !important;
            color: #FFFFFF !important;
        }

        body.dark table th {
            background-color: #2A2A2A !important;
            color: #FFFFFF !important;
            border-color: #3A3A3A !important;
        }

        body.dark table td {
            background-color: #1F1F1F !important;
            color: #E5E5E5 !important;
            border-color: #333 !important;
        }

        body.dark table tbody tr:hover {
            background-color: #2D2D2D !important;
        }
    </style>
</head>

<body>

    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        <h4 class="fw-bold text-center mb-4">Gudang Multi-Klien</h4>

        <div class="menu-title">Menu</div>

        <a href="{{ route('dashboard') }}" class="dashboard-special">🏠 Dashboard</a>
        <a href="{{ route('clients.index') }}" class="{{ request()->is('clients*') ? 'active' : '' }}">👥 Klien</a>
        <a href="{{ route('barang.index') }}" class="{{ request()->is('barang*') ? 'active' : '' }}">📦 Barang</a>
        <a href="{{ route('barang_masuk.index') }}" class="{{ request()->is('barang_masuk*') ? 'active' : '' }}">📥 Barang Masuk</a>
        <a href="{{ route('barang_keluar.index') }}" class="{{ request()->is('barang_keluar*') ? 'active' : '' }}">📤 Barang Keluar</a>
        <a href="{{ route('tagihan.index') }}" class="{{ request()->is('tagihan*') ? 'active' : '' }}">💰 Tagihan</a>

        <div class="menu-title">Tentang Kami</div>
        <a href="{{ route('tentang.kami') }}">😇 Profil</a>

        <div class="menu-title">Akun</div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger w-100 mt-2">Logout</button>
        </form>
    </div>

    {{-- Topbar --}}
    <div class="topbar d-flex" id="topbar">
        <h4 class="fw-bold text-center mb-10">Praktikum E-Logistik</h4>

        <div class="d-flex align-items-center gap-3">
            <button id="toggleDark" class="btn btn-outline-secondary">🌙</button>

            <span>{{ Auth::user()->name ?? 'User' }}</span>
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'User' }}" 
                 width="40" class="rounded-circle">
        </div>
    </div>

    {{-- MAIN CONTENT --}}
    <main class="content" id="content">
        @yield('content')
    </main>

    <script>
        const body = document.body;
        const sidebar = document.getElementById('sidebar');
        const topbar = document.getElementById('topbar');
        const toggleBtn = document.getElementById('toggleDark');

        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark');
            sidebar.classList.add('dark');
            topbar.classList.add('dark');
            toggleBtn.textContent = "☀️";
        }

        toggleBtn.addEventListener('click', () => {
            const isDark = body.classList.toggle('dark');
            sidebar.classList.toggle('dark');
            topbar.classList.toggle('dark');
            toggleBtn.textContent = isDark ? "☀️" : "🌙";
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    </script>

</body>
</html>
