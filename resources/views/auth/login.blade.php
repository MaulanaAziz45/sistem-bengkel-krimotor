<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Toko Krimotor</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --bg: #0f172a;
            --panel: rgba(15, 23, 42, 0.78);
            --panel-border: rgba(255, 255, 255, 0.12);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #ef4444;
            --accent-strong: #dc2626;
            --input: rgba(255, 255, 255, 0.06);
        }

        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: Figtree, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(239, 68, 68, 0.28), transparent 28%),
                radial-gradient(circle at bottom right, rgba(59, 130, 246, 0.22), transparent 30%),
                linear-gradient(135deg, #020617 0%, #0f172a 48%, #111827 100%);
        }

        .shell {
            min-height: 100%;
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            width: min(100%, 460px);
            border: 1px solid var(--panel-border);
            border-radius: 28px;
            padding: 32px;
            background: var(--panel);
            backdrop-filter: blur(18px);
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.42);
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(239, 68, 68, 0.12);
            color: #fecaca;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 18px 0 10px;
            font-size: clamp(28px, 5vw, 38px);
            line-height: 1.1;
        }

        p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .alert {
            margin-top: 18px;
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.14);
            color: #fecaca;
            border: 1px solid rgba(239, 68, 68, 0.25);
            font-size: 14px;
        }

        form {
            margin-top: 22px;
            display: grid;
            gap: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        input {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            padding: 14px 16px;
            background: var(--input);
            color: var(--text);
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        input:focus {
            border-color: rgba(239, 68, 68, 0.85);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.14);
        }

        .error {
            margin-top: 8px;
            color: #fca5a5;
            font-size: 13px;
        }

        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #cbd5e1;
        }

        .remember input {
            width: 18px;
            height: 18px;
            margin: 0;
            accent-color: var(--accent);
        }

        button {
            width: 100%;
            border: 0;
            border-radius: 16px;
            padding: 14px 16px;
            background: linear-gradient(135deg, var(--accent), var(--accent-strong));
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 18px 30px rgba(239, 68, 68, 0.24);
        }

        .footer {
            margin-top: 18px;
            font-size: 14px;
            color: var(--muted);
            text-align: center;
        }

        .footer a {
            color: #fda4af;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <div class="shell">
        <section class="card">
            <span class="eyebrow">Toko Krimotor</span>
            <h1>Masuk ke dashboard</h1>
            <p>Gunakan akun yang sudah terdaftar untuk mengakses halaman dashboard dan data servis.</p>

            @if ($errors->any())
                <div class="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@email.com">
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>
                </div>

                <button type="submit">Login</button>
            </form>

            <div class="footer">
                Kembali ke <a href="{{ url('/') }}">beranda</a>
            </div>
        </section>
    </div>
</body>
</html>