<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Toko Krimotor</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #f8fafc;
            --panel: #ffffff;
            --panel-2: #f1f5f9;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --accent: #dc2626;
            --accent-2: #991b1b;
            --success: #16a34a;
            --warning: #f59e0b;
        }

        * { box-sizing: border-box; }
        html, body { min-height: 100%; }
        body {
            margin: 0;
            font-family: Figtree, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top right, rgba(220, 38, 38, 0.11), transparent 24%),
                radial-gradient(circle at bottom left, rgba(15, 118, 110, 0.08), transparent 18%),
                linear-gradient(180deg, #ffffff 0%, var(--bg) 100%);
        }

        a { color: inherit; text-decoration: none; }

        .app-shell {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 24px;
            border-right: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(18px);
            display: flex;
            flex-direction: column;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: white;
            font-weight: 800;
            letter-spacing: 0.02em;
            box-shadow: 0 14px 30px rgba(220, 38, 38, 0.24);
            align-self: flex-start;
        }

        .brand-badge span {
            display: inline-grid;
            place-items: center;
            width: 28px;
            height: 28px;
            border-radius: 10px;
            background: rgba(255,255,255,0.15);
        }

        .sidebar h2 {
            margin: 18px 0 6px;
            font-size: 22px;
        }

        .sidebar p {
            margin: 0 0 22px;
            color: var(--muted);
            line-height: 1.6;
            font-size: 14px;
        }

        .nav-group {
            display: grid;
            gap: 10px;
            flex-grow: 1;
            align-content: flex-start;
        }

        .nav-link,
        .nav-link-active {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid transparent;
            transition: all 0.18s ease;
            font-weight: 600;
        }

        .nav-link {
            background: rgba(255,255,255,0.8);
            color: var(--text);
            border-color: var(--border);
        }

        .nav-link:hover,
        .nav-link-active {
            background: rgba(220, 38, 38, 0.08);
            border-color: rgba(220, 38, 38, 0.2);
            color: var(--accent-2);
        }

        .nav-link .badge,
        .nav-link-active .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            min-width: 32px;
        }

        .nav-link-active .badge {
            background: var(--accent);
            color: white;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            display: grid;
            gap: 12px;
        }

        .button,
        .button-secondary,
        .button-danger,
        .button-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 14px;
            padding: 12px 16px;
            border: 1px solid transparent;
            font-weight: 700;
            cursor: pointer;
        }

        .button {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            color: white;
            box-shadow: 0 14px 26px rgba(220, 38, 38, 0.22);
        }

        .button-secondary {
            background: white;
            border-color: var(--border);
            color: var(--text);
        }

        .button-danger {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .button-link {
            background: transparent;
            color: var(--accent-2);
            padding-left: 0;
            padding-right: 0;
        }

        .main {
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-title {
            display: grid;
            gap: 6px;
        }

        .page-title span {
            color: var(--muted);
            font-size: 14px;
            font-weight: 600;
        }

        .page-title h1 {
            margin: 0;
            font-size: clamp(26px, 3vw, 38px);
            letter-spacing: -0.03em;
        }

        .toolbar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .flash {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 16px;
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #bbf7d0;
            font-weight: 600;
        }

        .panel {
            background: rgba(255,255,255,0.9);
            border: 1px solid var(--border);
            border-radius: 26px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 22px 22px 0;
            flex-wrap: wrap;
        }

        .panel-body {
            padding: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-grid > div {
            display: grid;
            gap: 8px;
        }

        .form-grid label {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
        }

        .form-grid input,
        .form-grid select,
        .form-grid textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 14px 16px;
            font: inherit;
            color: var(--text);
            background: white;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .form-grid textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-grid input:focus,
        .form-grid select:focus,
        .form-grid textarea:focus {
            border-color: rgba(220, 38, 38, 0.8);
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.12);
        }

        .form-grid .full {
            grid-column: 1 / -1;
        }

        .error-text {
            color: #b91c1c;
            font-size: 13px;
            font-weight: 600;
        }

        .muted { color: var(--muted); }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 20px;
            border-radius: 24px;
            border: 1px solid var(--border);
            background: linear-gradient(180deg, #fff, #f8fafc);
        }

        .stat-card span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
        }

        .stat-card strong {
            display: block;
            margin-top: 10px;
            font-size: 30px;
            letter-spacing: -0.03em;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 18px;
        }

        .data-table th,
        .data-table td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }

        .data-table th {
            background: #f8fafc;
            color: #334155;
            font-size: 12px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .actions-inline {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty-state {
            padding: 24px;
            text-align: center;
            color: var(--muted);
            background: #f8fafc;
            border-radius: 18px;
            border: 1px dashed #cbd5e1;
        }

        @media (max-width: 1200px) {
            .app-shell { grid-template-columns: 1fr; }

            .sidebar {
                position: relative;
                height: auto;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 640px) {
            .main { padding: 18px; }
            .sidebar { padding: 18px; }
            .stats-grid { grid-template-columns: 1fr; }
            .panel-header, .topbar { align-items: flex-start; }
            .toolbar { justify-content: flex-start; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@php
    $currentRoute = Route::currentRouteName();
    
    // Dashboard dikembalikan dan ditaruh paling atas
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => '⌂'],
        ['label' => 'Kendaraan', 'route' => 'kendaraan.index', 'icon' => '🚗'],
        ['label' => 'Sparepart', 'route' => 'sparepart.index', 'icon' => '🔩'],
        ['label' => 'Servis', 'route' => 'servis.index', 'icon' => '🛠'],
    ];
@endphp
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand-badge" href="{{ route('dashboard') }}"><span>TK</span> Toko Krimotor</a>
        <h2>Admin Panel</h2>
        <p>Pusat kendali utama untuk memantau dashboard, mengelola kendaraan, sparepart, dan riwayat servis bengkel.</p>

        <nav class="nav-group">
            @foreach ($navItems as $item)
                @php
                    // Logika mencocokkan route utama agar menu tetap aktif di sub-halaman
                    $isActive = $currentRoute === $item['route'] || str_starts_with($currentRoute, explode('.', $item['route'])[0]);
                @endphp
                <a href="{{ route($item['route']) }}" class="{{ $isActive ? 'nav-link-active' : 'nav-link' }}">
                    <!-- Ikon diletakkan di depan tulisan agar sejajar rapi di sebelah kiri -->
                    <span class="badge">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-footer">
            <a href="{{ url('/') }}" class="button-secondary">Beranda</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button-danger" style="width:100%;">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="topbar">
            <div class="page-title">
                <span>@yield('eyebrow', 'Dashboard')</span>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>

            <div class="toolbar">
                @yield('toolbar')
            </div>
        </div>

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>