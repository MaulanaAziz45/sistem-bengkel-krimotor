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
            --panel-border: rgba(255,255,255,.12);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #ef4444;
            --accent-strong: #dc2626;
            --input: rgba(255,255,255,.06);
        }

        *{
            box-sizing:border-box;
        }

        html,body{
            height:100%;
        }

        body{
            margin:0;
            font-family:Figtree,sans-serif;
            color:var(--text);
            background:
                radial-gradient(circle at top left, rgba(239,68,68,.28), transparent 28%),
                radial-gradient(circle at bottom right, rgba(59,130,246,.22), transparent 30%),
                linear-gradient(135deg,#020617 0%,#0f172a 48%,#111827 100%);
        }

        .shell{
            min-height:100%;
            display:grid;
            place-items:center;
            padding:24px;
        }

        .card{
            width:min(100%,460px);
            border:1px solid var(--panel-border);
            border-radius:28px;
            padding:32px;
            background:var(--panel);
            backdrop-filter:blur(18px);
            box-shadow:0 24px 80px rgba(0,0,0,.42);
        }

        .eyebrow{
            display:inline-flex;
            align-items:center;
            padding:8px 12px;
            border-radius:999px;
            background:rgba(239,68,68,.12);
            color:#fecaca;
            font-size:12px;
            font-weight:700;
            text-transform:uppercase;
        }

        h1{
            margin:18px 0 10px;
            font-size:36px;
        }

        p{
            margin:0;
            color:var(--muted);
            line-height:1.6;
        }

        .alert{
            margin-top:18px;
            padding:12px 14px;
            border-radius:14px;
            background:rgba(239,68,68,.14);
            color:#fecaca;
            border:1px solid rgba(239,68,68,.25);
        }

        .success{
            margin-top:18px;
            padding:12px 14px;
            border-radius:14px;
            background:rgba(34,197,94,.15);
            color:#bbf7d0;
            border:1px solid rgba(34,197,94,.3);
        }

        form{
            margin-top:22px;
            display:grid;
            gap:16px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
        }

        input[type=text],
        input[type=password]{
            width:100%;
            border:1px solid rgba(255,255,255,.12);
            border-radius:16px;
            padding:14px 16px;
            background:var(--input);
            color:white;
            outline:none;
        }

        input:focus{
            border-color:#ef4444;
            box-shadow:0 0 0 4px rgba(239,68,68,.14);
        }

        .error{
            color:#fca5a5;
            font-size:13px;
            margin-top:6px;
        }

        .row{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .remember{
            display:flex;
            align-items:center;
            gap:10px;
        }

        button{
            width:100%;
            border:none;
            border-radius:16px;
            padding:14px;
            background:linear-gradient(135deg,#ef4444,#dc2626);
            color:white;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
        }

        .footer{
            margin-top:22px;
            text-align:center;
            color:var(--muted);
            line-height:1.8;
        }

        .footer a{
            color:#fda4af;
            text-decoration:none;
            font-weight:bold;
        }

        .footer a:hover{
            text-decoration:underline;
        }

    </style>
</head>

<body>

<div class="shell">

    <section class="card">

        <span class="eyebrow">Toko Krimotor</span>

        <h1>Masuk ke Dashboard</h1>

        <p>
            Gunakan akun yang telah terdaftar untuk mengakses dashboard dan data servis.
        </p>

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">

            @csrf

            <div>
                <label>Username</label>

<input
    type="text"
    name="username"
    value="{{ old('username') }}"
    placeholder="Masukkan Username"
    required>

               @error('username')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div>

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan Password"
                    required>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <div class="row">

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Ingat Saya
                </label>

            </div>

            <button type="submit">
                Login
            </button>

        </form>

        <div class="footer">

            Belum punya akun?

            <a href="{{ route('register') }}">
                Daftar Sekarang
            </a>

            <br><br>

            Kembali ke
            <a href="{{ url('/') }}">
                Beranda
            </a>

        </div>

    </section>

</div>

</body>
</html>