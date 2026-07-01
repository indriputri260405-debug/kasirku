<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Halaman Tidak Ditemukan | Kasirku</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fdf6f0; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }
        .bg-deco { position:fixed; inset:0; pointer-events:none; z-index:0; }
        .bg-circle {
            position:absolute; border-radius:50%;
            background:radial-gradient(circle,rgba(92,26,14,0.06),transparent 70%);
        }
        .bg-circle:nth-child(1) { width:600px;height:600px;top:-200px;right:-200px; }
        .bg-circle:nth-child(2) { width:400px;height:400px;bottom:-100px;left:-100px; }

        .container {
            position:relative; z-index:1;
            text-align:center; padding:40px 24px; max-width:500px;
            animation:floatIn 0.6s cubic-bezier(0.34,1.56,0.64,1);
        }
        @keyframes floatIn {
            from{opacity:0;transform:translateY(30px);}
            to{opacity:1;transform:translateY(0);}
        }

        /* Animasi kopi tumpah */
        .error-illustration {
            width:140px; height:140px; margin:0 auto 28px;
            position:relative;
        }
        .cup {
            width:80px; height:60px;
            background:linear-gradient(135deg,#5c1a0e,#7a2518);
            border-radius:0 0 20px 20px;
            margin:0 auto; position:relative;
            box-shadow:0 8px 24px rgba(92,26,14,0.3);
        }
        .cup::before {
            content:''; position:absolute; right:-20px; top:10px;
            width:20px; height:30px;
            border:6px solid #7a2518; border-left:none;
            border-radius:0 12px 12px 0;
        }
        .cup-top {
            width:90px; height:10px;
            background:#5c1a0e; border-radius:4px;
            margin:0 auto 4px; opacity:0.6;
        }
        .spill {
            position:absolute; bottom:-10px; left:50%;
            transform:translateX(-50%);
            width:50px; height:14px;
            background:rgba(92,26,14,0.4);
            border-radius:50%; filter:blur(4px);
            animation:spillAnim 2s ease infinite;
        }
        @keyframes spillAnim {
            0%,100%{transform:translateX(-50%) scaleX(1);}
            50%{transform:translateX(-50%) scaleX(1.2);}
        }
        .steam {
            position:absolute; top:-30px; left:50%;
            display:flex; gap:8px; transform:translateX(-50%);
        }
        .steam span {
            width:3px; height:20px;
            background:rgba(92,26,14,0.2);
            border-radius:3px;
            animation:steamRise 1.5s ease infinite;
        }
        .steam span:nth-child(2){animation-delay:0.3s;}
        .steam span:nth-child(3){animation-delay:0.6s;}
        @keyframes steamRise {
            0%{transform:translateY(0) scaleX(1);opacity:0.5;}
            100%{transform:translateY(-20px) scaleX(1.5);opacity:0;}
        }

        .error-code {
            font-size:6rem; font-weight:900; line-height:1;
            background:linear-gradient(135deg,#5c1a0e,#b45309);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
            letter-spacing:-4px; margin-bottom:8px;
        }
        .error-title {
            font-size:1.4rem; font-weight:800;
            color:#1a0a08; margin-bottom:12px;
        }
        .error-desc {
            font-size:0.9rem; color:#8a7570;
            line-height:1.6; margin-bottom:32px;
        }

        .btn-group { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
        .btn-primary {
            display:inline-flex; align-items:center; gap:8px;
            padding:12px 24px;
            background:linear-gradient(135deg,#5c1a0e,#7a2518);
            color:#fff; text-decoration:none;
            border-radius:14px; font-weight:700; font-size:0.88rem;
            transition:all 0.2s;
            box-shadow:0 8px 24px rgba(92,26,14,0.3);
        }
        .btn-primary:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(92,26,14,0.4); }
        .btn-secondary {
            display:inline-flex; align-items:center; gap:8px;
            padding:12px 24px; background:#fff;
            border:1.5px solid #e2d5cc;
            color:#4a3530; text-decoration:none;
            border-radius:14px; font-weight:700; font-size:0.88rem;
            transition:all 0.2s;
        }
        .btn-secondary:hover { border-color:#5c1a0e; color:#5c1a0e; transform:translateY(-2px); }
        .brand { margin-top:40px; font-size:0.82rem; color:#c4a99a; font-weight:600; }
    </style>
</head>
<body>
    <div class="bg-deco">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <div class="container">
        <div class="error-illustration">
            <div class="steam">
                <span></span><span></span><span></span>
            </div>
            <div class="cup-top"></div>
            <div class="cup"></div>
            <div class="spill"></div>
        </div>

        <div class="error-code">404</div>
        <div class="error-title">Halaman Tidak Ditemukan</div>
        <div class="error-desc">
            Oops! Sepertinya kopi yang kamu cari sudah habis. ☕<br>
            Halaman yang kamu tuju tidak ada atau sudah dipindahkan.
        </div>

        <div class="btn-group">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}" class="btn-secondary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                Kembali
            </a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn-primary">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Ke Dashboard
            </a>
        </div>

        <div class="brand">☕ Kasirku — Point of Sales</div>
    </div>
</body>
</html>
