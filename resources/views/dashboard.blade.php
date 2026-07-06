<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Toko Krimotor</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #f8fafc;
            --panel: #ffffff;
            --panel-border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --accent: #dc2626;
        }

        * { box-sizing: border-box; }
        html, body { min-height: 100%; }
        body {
            margin: 0;
            font-family: Figtree, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top right, rgba(220, 38, 38, 0.12), transparent 24%),
                linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        .wrap {
            min-height: 100vh;
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .brand {
            display: grid;
            gap: 6px;
        }

        .brand span {
            color: var(--muted);
            font-size: 14px;
        }

        .brand h1 {
            margin: 0;
            font-size: clamp(28px, 4vw, 40px);
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .button,
        .button-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            padding: 12px 16px;
            text-decoration: none;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .button {
            background: var(--accent);
            color: #fff;
        }

        .button-secondary {
            background: #fff;
            color: var(--text);
            border-color: var(--panel-border);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 22px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.06);
        }

        .card h2 {
            margin: 0 0 10px;
            font-size: 18px;
        }

        .card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
            margin-top: 18px;
        }

        .stat {
            padding: 18px;
            border-radius: 20px;
            background: linear-gradient(180deg, #fff, #f8fafc);
            border: 1px solid var(--panel-border);
        }

        .stat strong {
            display: block;
            font-size: 26px;
            margin-bottom: 6px;
        }

        .stat span {
            color: var(--muted);
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="topbar">
            <div class="brand">
                <span>Sudah berhasil masuk</span>
                <h1>Dashboard Toko Krimotor</h1>
            </div>

            <div class="actions">
                <a class="button-secondary" href="{{ url('/') }}">Beranda</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button" type="submit" style="border:0; cursor:pointer;">Logout</button>
                </form>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <h2>Selamat datang</h2>
                <p>Halaman ini menjadi titik masuk setelah login. Dari sini nanti Anda bisa mengarahkan ke modul pelanggan, kendaraan, mekanik, sparepart, servis, dan detail servis.</p>
            </div>

            <div class="card">
                <h2>Modul utama</h2>
                <p>Gunakan dashboard ini sebagai pusat navigasi admin untuk mengelola data operasional bengkel.</p>
            </div>
        </div>

        <div class="stats">
            <div class="stat">
                <strong>6</strong>
                <span>Modul data utama</span>
            </div>
            <div class="stat">
                <strong>1</strong>
                <span>Dashboard terproteksi</span>
            </div>
            <div class="stat">
                <strong>Login</strong>
                <span>Terhubung ke sesi user</span>
            </div>
        </div>
    </div>
</body>
</html>