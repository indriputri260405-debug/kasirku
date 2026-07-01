<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | Kasirku</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fdf6f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Background dekoratif */
        .bg-deco {
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
        }
        .bg-circle {
            position: absolute; border-radius: 50%;
            background: radial-gradient(circle, rgba(92,26,14,0.06), transparent 70%);
        }
        .bg-circle:nth-child(1) { width:600px; height:600px; top:-200px; right:-200px; }
        .bg-circle:nth-child(2) { width:400px; height:400px; bottom:-100px; left:-100px; }

        .container {
            position: relative; z-index: 1;
            text-align: center; padding: 40px 24px;
            max-width: 480px;
            animation: floatIn 0.6s cubic-bezier(0.34,1.56,0.64,1);
        }
        @keyframes floatIn {
            from { opacity:0; transform:translateY(30px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .error-icon {
            width: 120px; height: 120px;
            background: linear-gradient(135deg, #5c1a0e, #7a2518);
            border-radius: 32px;
            display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem;
            margin: 0 auto 28px;
            box-shadow: 0 20px 60px rgba(92,26,14,0.3);
            animation: pulse 2s ease infinite;
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 20px 60px rgba(92,26,14,0.3); }
            50%       { box-shadow: 0 20px 80px rgba(92,26,14,0.5); }
        }

        .error-code {
            font-size: 6rem; font-weight: 900; line-height: 1;
            color: #5c1a0e; letter-spacing: -4px;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #5c1a0e, #b45309);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .error-title {
            font-size: 1.4rem; font-weight: 800;
            color: #1a0a08; margin-bottom: 12px;
        }
        .error-desc {
            font-size: 0.9rem; color: #8a7570;
            line-height: 1.6; margin-bottom: 32px;
        }

        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            background: linear-gradient(135deg, #5c1a0e, #7a2518);
            color: #fff; text-decoration: none;
            border-radius: 14px; font-weight: 700; font-size: 0.9rem;
            transition: all 0.2s;
            box-shadow: 0 8px 24px rgba(92,26,14,0.3);
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(92,26,14,0.4);
        }

        .brand {
            margin-top: 40px;
            font-size: 0.82rem; color: #c4a99a; font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="bg-deco">
        <div class="bg-circle"></div>
        <div class="bg-circle"></div>
    </div>

    <div class="container">
        <div class="error-icon">🔒</div>
        <div class="error-code">403</div>
        <div class="error-title">Akses Ditolak</div>
        <div class="error-desc">
            Kamu tidak memiliki izin untuk mengakses halaman ini.<br>
            Halaman ini hanya bisa diakses oleh Administrator.
        </div>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}" class="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali ke Halaman Sebelumnya
        </a>
        <div class="brand">☕ Kasirku — Point of Sales</div>
    </div>
</body>
</html>
