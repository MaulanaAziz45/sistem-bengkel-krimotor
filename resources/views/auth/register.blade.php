<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | Toko Krimotor</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        :root{
            --bg:#0f172a;
            --panel:rgba(15,23,42,.78);
            --panel-border:rgba(255,255,255,.12);
            --text:#e2e8f0;
            --muted:#94a3b8;
            --accent:#ef4444;
            --accent2:#dc2626;
            --input:rgba(255,255,255,.06);
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Figtree,sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
            radial-gradient(circle at top left, rgba(239,68,68,.28), transparent 28%),
            radial-gradient(circle at bottom right, rgba(59,130,246,.22), transparent 30%),
            linear-gradient(135deg,#020617 0%,#0f172a 48%,#111827 100%);
            color:white;
        }

        .card{
            width:460px;
            padding:35px;
            border-radius:28px;
            background:var(--panel);
            border:1px solid var(--panel-border);
            backdrop-filter:blur(18px);
            box-shadow:0 24px 80px rgba(0,0,0,.45);
        }

        .eyebrow{
            display:inline-block;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(239,68,68,.15);
            color:#fecaca;
            font-size:12px;
            font-weight:bold;
            text-transform:uppercase;
        }

        h1{
            margin:18px 0 10px;
            font-size:34px;
        }

        p{
            color:#94a3b8;
            margin-bottom:25px;
            line-height:1.6;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:600;
        }

        input{
            width:100%;
            padding:14px 16px;
            margin-bottom:18px;
            border-radius:16px;
            border:1px solid rgba(255,255,255,.12);
            background:var(--input);
            color:white;
            outline:none;
        }

        input:focus{
            border-color:#ef4444;
            box-shadow:0 0 0 4px rgba(239,68,68,.15);
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg,#ef4444,#dc2626);
            color:white;
            font-size:15px;
            font-weight:bold;
            cursor:pointer;
            margin-top:8px;
        }

        .footer{
            margin-top:22px;
            text-align:center;
            color:#94a3b8;
        }

        .footer a{
            color:#fca5a5;
            text-decoration:none;
            font-weight:bold;
        }

        .footer a:hover{
            text-decoration:underline;
        }

        .alert{
            margin-bottom:18px;
            padding:12px;
            border-radius:12px;
            background:rgba(239,68,68,.15);
            color:#fecaca;
        }

        .error{
            color:#fca5a5;
            font-size:13px;
            margin-top:-12px;
            margin-bottom:12px;
        }
    </style>
</head>
<body>

<div class="card">

    <span class="eyebrow">TOKO KRIMOTOR</span>

    <h1>Daftar Akun</h1>

    <p>Silakan buat akun baru untuk mengakses dashboard.</p>

    @if($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <label>Nama Lengkap</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan Nama"
            required>

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror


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


        <label>Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan Email"
            required>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror


        <label>Password</label>
        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
            required>

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror


        <label>Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            placeholder="Konfirmasi Password"
            required>

        <button type="submit">
            Register
        </button>

    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login</a>
    </div>

</div>

</body>
</html>