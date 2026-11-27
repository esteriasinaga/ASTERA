<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'ASTERA')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, Arial, sans-serif; background: #f5f6fa; color: #222; }
        nav { background: #1f2d5c; color: #fff; padding: 12px 24px; display: flex; align-items: center; gap: 20px; }
        nav .brand { font-weight: 700; font-size: 18px; margin-right: auto; }
        nav a { color: #fff; text-decoration: none; }
        nav button { background: transparent; color: #fff; border: 1px solid #fff; padding: 6px 12px; border-radius: 6px; cursor: pointer; }
        main { max-width: 960px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .card.narrow { max-width: 420px; margin: 40px auto; }
        label { display: block; margin: 12px 0 4px; font-size: 14px; }
        input[type=text], input[type=email], input[type=password] { width: 100%; padding: 10px; border: 1px solid #ccd; border-radius: 6px; }
        .btn { display: inline-block; width: 100%; padding: 10px; margin-top: 16px; border: 0; border-radius: 6px; background: #1f2d5c; color: #fff; text-align: center; text-decoration: none; cursor: pointer; font-size: 15px; }
        .btn.google { background: #fff; color: #222; border: 1px solid #ccd; }
        .error { background: #fde8e8; color: #9b1c1c; padding: 10px; border-radius: 6px; margin-bottom: 12px; font-size: 14px; }
        .muted { color: #667; font-size: 14px; text-align: center; margin-top: 16px; }
    </style>
</head>
<body>
    <nav>
        <span class="brand">ASTERA</span>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('kegiatan.index') }}">Daftar Kegiatan</a>
            @endif
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @endauth
    </nav>
    <main>
        @yield('content')
    </main>
</body>
</html>
