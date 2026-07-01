<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasirku - Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Nunito',sans-serif; background:#f5f0ee; min-height:100vh; }

        .navbar {
            background:#5c1a0e; color:#fff;
            padding:16px 32px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .navbar .brand { font-size:1.3rem; font-weight:700; }

        .btn-logout {
            background:#4a90d9; color:#fff; border:none;
            padding:8px 20px; border-radius:8px; cursor:pointer;
            font-family:'Nunito',sans-serif; font-weight:700;
            font-size:0.9rem;
        }
        .btn-logout:hover { background:#357abd; }

        .content { max-width:900px; margin:50px auto; padding:0 20px; }

        .alert-success {
            background:#d4edda; color:#155724;
            padding:12px 20px; border-radius:8px; margin-bottom:20px;
            font-weight:600;
        }

        .welcome-card {
            background:#fff; border-radius:16px; padding:48px;
            box-shadow:0 4px 20px rgba(0,0,0,0.08); text-align:center;
        }
        .welcome-card h1 { color:#5c1a0e; font-size:1.8rem; margin-bottom:10px; }
        .welcome-card p { color:#666; font-size:1rem; margin-top:8px; }
        .badge {
            display:inline-block; background:#4a90d9; color:#fff;
            padding:5px 18px; border-radius:20px; font-size:0.8rem;
            font-weight:700; margin-top:14px; text-transform:uppercase;
            letter-spacing:1px;
        }
        .badge.admin { background:#5c1a0e; }
    </style>
</head>
<body>

<div class="navbar">
    <div class="brand">☕ Kasirku</div>
    <div style="display:flex;align-items:center;gap:16px;">
        <span>Halo, <strong>{{ Auth::user()->name }}</strong></span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</div>

<div class="content">

    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif

    <div class="welcome-card">
        <h1>Selamat Datang di Kasirku! ☕</h1>
        <p>Kamu berhasil login sebagai <strong>{{ Auth::user()->name }}</strong></p>
        <div class="badge {{ Auth::user()->role }}">{{ Auth::user()->role }}</div>
        <p style="margin-top:24px; color:#999; font-size:0.9rem;">
            Halaman dashboard — siap dikembangkan lebih lanjut.
        </p>
    </div>

</div>

</body>
</html>
