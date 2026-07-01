<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Kasirku</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brown:     #5c1a0e;
            --brown-lt:  #7a2518;
            --brown-xlt: #f5ede9;
            --cream:     #fafaf9;
            --muted:     #f0ebe7;
            --border:    #e5ddd8;
            --text:      #1a0a08;
            --text-md:   #4a3530;
            --text-muted:#8a7570;
            --blue:      #3b82f6;
            --green:     #16a34a;
            --red:       #dc2626;
            --orange:    #ea580c;
            --purple:    #7c3aed;
            --sidebar-w: 232px;
            --topbar-h:  64px;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
            height: 100vh;
            overflow: hidden;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--brown);
            display: flex; flex-direction: column;
            flex-shrink: 0;
            transition: width 0.3s ease;
            overflow: hidden;
        }
        .sidebar.collapsed { width: 64px; }

        .sidebar-brand {
            padding: 18px 14px;
            display: flex; align-items: center; gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        .brand-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem; flex-shrink: 0;
        }
        .brand-text strong { color:#fff; font-size:0.9rem; white-space:nowrap; display:block; }
        .brand-text span   { color:rgba(255,255,255,0.5); font-size:0.72rem; white-space:nowrap; }

        .sidebar-toggle {
            margin: 10px 10px 4px;
            background: rgba(255,255,255,0.08);
            border: none; border-radius: 8px; color: rgba(255,255,255,0.6);
            cursor: pointer; padding: 7px;
            display: flex; align-items: center; justify-content: center;
            transition: background 0.2s; flex-shrink: 0;
        }
        .sidebar-toggle:hover { background: rgba(255,255,255,0.15); color:#fff; }

        .sidebar-nav { flex:1; padding: 6px 8px; overflow-y:auto; }

        .nav-section {
            font-size: 0.65rem; font-weight: 700; letter-spacing: 1px;
            color: rgba(255,255,255,0.35); text-transform: uppercase;
            padding: 12px 10px 5px; white-space: nowrap;
        }
        .sidebar.collapsed .nav-section { opacity:0; }

        .nav-item {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 10px; border-radius: 10px;
            color: rgba(255,255,255,0.65);
            text-decoration: none; font-size: 0.85rem; font-weight: 500;
            transition: all 0.18s; white-space: nowrap; overflow: hidden;
            cursor: pointer; border: none; background: none; width: 100%;
            text-align: left;
        }
        .nav-item:hover  { background: rgba(255,255,255,0.1); color:#fff; }
        .nav-item.active { background: rgba(255,255,255,0.18); color:#fff; font-weight:700; }
        .nav-item svg    { flex-shrink:0; }
        .nav-label       { white-space:nowrap; }

        .sidebar-footer {
            padding: 8px; border-top: 1px solid rgba(255,255,255,0.08); flex-shrink:0;
        }
        .nav-item.logout { color:#fca5a5; }
        .nav-item.logout:hover { background: rgba(220,38,38,0.2); color:#fca5a5; }

        .sidebar.collapsed .nav-label,
        .sidebar.collapsed .brand-text { display:none; }

        /* ── MAIN ── */
        .main { flex:1; display:flex; flex-direction:column; overflow:hidden; }

        /* ── TOPBAR ── */
        .topbar {
            height: var(--topbar-h); background:#fff;
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            display: flex; align-items: center; justify-content: space-between;
            flex-shrink: 0;
        }
        .page-title h1 { font-size:1.1rem; font-weight:800; }
        .page-title p  { font-size:0.75rem; color:var(--text-muted); margin-top:1px; }
        .topbar-right  { display:flex; align-items:center; gap:14px; }

        .notif-btn {
            width:38px; height:38px; border-radius:10px;
            background:var(--muted); border:none; cursor:pointer;
            display:flex; align-items:center; justify-content:center;
            color:var(--text-md); transition:background 0.2s;
        }
        .notif-btn:hover { background:var(--border); }

        .clock-box {
            background:var(--muted); padding:6px 12px; border-radius:10px; text-align:right;
        }
        .clock-time { font-size:0.88rem; font-weight:700; color:var(--brown); }
        .clock-zone { font-size:0.65rem; color:var(--text-muted); }

        .user-badge {
            display:flex; align-items:center; gap:9px;
            background:var(--muted); padding:5px 12px 5px 5px; border-radius:10px;
        }
        .user-avatar {
            width:30px; height:30px; border-radius:8px;
            background:var(--brown); color:#fff;
            display:flex; align-items:center; justify-content:center;
            font-size:0.75rem; font-weight:700;
        }
        .user-name { font-size:0.8rem; font-weight:700; }
        .user-role { font-size:0.68rem; color:var(--text-muted); }

        /* ── PAGE CONTENT ── */
        .page-content {
            flex:1; overflow-y:auto; padding:24px 28px;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width:5px; height:5px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:var(--border); border-radius:4px; }

        /* ── SHARED COMPONENTS ── */
        .stats-grid {
            display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px;
        }
        .stat-card {
            background:#fff; border-radius:16px; padding:20px 22px;
            border:1.5px solid var(--border);
            display:flex; align-items:center; gap:16px;
        }
        .stat-icon {
            width:48px; height:48px; border-radius:14px;
            display:flex; align-items:center; justify-content:center;
            font-size:1.4rem; flex-shrink:0;
        }
        .stat-label { font-size:0.75rem; color:var(--text-muted); font-weight:600; margin-bottom:4px; }
        .stat-value { font-size:1.35rem; font-weight:800; }
        .stat-value.purple { color:var(--purple); }
        .stat-value.blue   { color:var(--blue); }
        .stat-value.green  { color:var(--green); }
        .stat-value.orange { color:var(--orange); }
        .stat-value.brown  { color:var(--brown); }
        .stat-value.red    { color:var(--red); }

        .card {
            background:#fff; border-radius:16px;
            border:1.5px solid var(--border); padding:22px;
        }
        .card-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:18px;
        }
        .card-title { font-size:0.95rem; font-weight:800; }
        .card-subtitle { font-size:0.75rem; color:var(--text-muted); margin-top:2px; }

        .btn {
            padding:9px 18px; border-radius:10px; font-size:0.82rem; font-weight:700;
            cursor:pointer; border:none; font-family:'Plus Jakarta Sans',sans-serif;
            display:inline-flex; align-items:center; gap:6px; transition:all 0.2s;
        }
        .btn-primary { background:var(--brown); color:#fff; }
        .btn-primary:hover { background:var(--brown-lt); }
        .btn-outline { background:#fff; color:var(--text-md); border:1.5px solid var(--border); }
        .btn-outline:hover { border-color:var(--brown); color:var(--brown); }
        .btn-danger { background:#fff; color:var(--red); border:1.5px solid #fca5a5; }
        .btn-danger:hover { background:var(--red); color:#fff; border-color:var(--red); }
        .btn-sm { padding:6px 12px; font-size:0.75rem; }
        .btn-icon { width:32px; height:32px; padding:0; justify-content:center; }

        table { width:100%; border-collapse:collapse; }
        thead th {
            font-size:0.75rem; font-weight:700; color:var(--text-muted);
            text-transform:uppercase; letter-spacing:0.5px;
            padding:10px 14px; text-align:left;
            border-bottom:1.5px solid var(--border);
            background:var(--muted); white-space:nowrap;
        }
        thead th:first-child { border-radius:8px 0 0 8px; }
        thead th:last-child  { border-radius:0 8px 8px 0; }
        tbody td {
            padding:12px 14px; font-size:0.84rem;
            border-bottom:1px solid var(--muted);
            vertical-align:middle;
        }
        tbody tr:last-child td { border:none; }
        tbody tr:hover td { background:var(--cream); }

        .badge {
            display:inline-block; padding:3px 10px; border-radius:20px;
            font-size:0.7rem; font-weight:700;
        }
        .badge-green  { background:#dcfce7; color:var(--green); }
        .badge-blue   { background:#dbeafe; color:var(--blue); }
        .badge-red    { background:#fee2e2; color:var(--red); }
        .badge-orange { background:#ffedd5; color:var(--orange); }
        .badge-brown  { background:var(--brown-xlt); color:var(--brown); }

        input[type=text], input[type=number], input[type=date],
        select, textarea {
            padding:9px 14px; border:1.5px solid var(--border);
            border-radius:10px; font-size:0.85rem;
            font-family:'Plus Jakarta Sans',sans-serif;
            outline:none; transition:border-color 0.2s;
            background:#fff; color:var(--text);
        }
        input:focus, select:focus, textarea:focus { border-color:var(--brown); }

        .search-wrap {
            position:relative; display:inline-flex; align-items:center;
        }
        .search-wrap svg { position:absolute; left:12px; color:var(--text-muted); }
        .search-wrap input { padding-left:36px; }

        /* ── MODAL ── */
        .modal-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.45); z-index:200;
            align-items:center; justify-content:center;
        }
        .modal-overlay.show { display:flex; }
        .modal-box {
            background:#fff; border-radius:20px; padding:28px;
            width:480px; max-width:96vw;
            animation:popIn 0.22s ease; max-height:90vh; overflow-y:auto;
        }
        @keyframes popIn {
            from { opacity:0; transform:scale(0.93); }
            to   { opacity:1; transform:scale(1); }
        }
        .modal-title { font-size:1rem; font-weight:800; margin-bottom:20px; }
        .form-group { margin-bottom:14px; }
        .form-label { font-size:0.78rem; font-weight:700; color:var(--text-md); display:block; margin-bottom:5px; }
        .form-control { width:100%; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
        .modal-actions { display:flex; gap:10px; margin-top:20px; justify-content:flex-end; }

        /* ── ALERT ── */
        .alert { padding:12px 16px; border-radius:10px; font-size:0.84rem; margin-bottom:16px; }
        .alert-success { background:#dcfce7; color:var(--green); border:1px solid #86efac; }
        .alert-error   { background:#fee2e2; color:var(--red);   border:1px solid #fca5a5; }

        /* ── TOAST ── */
        .toast {
            position:fixed; top:20px; right:20px;
            background:#fff; border:1.5px solid #86efac;
            border-radius:14px; padding:13px 18px;
            display:flex; align-items:center; gap:10px;
            box-shadow:0 8px 30px rgba(0,0,0,0.1);
            z-index:300; transform:translateX(130%);
            transition:transform 0.35s cubic-bezier(0.34,1.56,0.64,1);
            min-width:220px;
        }
        .toast.show { transform:translateX(0); }
        .toast-icon { font-size:1.2rem; }
        .toast-msg  { font-size:0.82rem; font-weight:700; color:var(--green); }
        .toast.error { border-color:#fca5a5; }
        .toast.error .toast-msg { color:var(--red); }

        @media(max-width:768px) {
            .stats-grid { grid-template-columns:1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">☕</div>
        <div class="brand-text">
            <strong>Pos System</strong>
            <span>Sistem kasir</span>
        </div>
    </div>

    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <svg id="toggle-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <path d="M15 18l-6-6 6-6"/>
        </svg>
    </button>

    <nav class="sidebar-nav">
        <div class="nav-section">Menu</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            </svg>
            <span class="nav-label">Dashboard</span>
        </a>

        <a href="{{ route('admin.barang') }}"
           class="nav-item {{ request()->routeIs('admin.barang*') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                <path d="M16 3H8l-2 4h12l-2-4z"/>
            </svg>
            <span class="nav-label">Barang & Stok</span>
        </a>

        <a href="{{ route('admin.transaksi') }}"
           class="nav-item {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <span class="nav-label">Riwayat Transaksi</span>
        </a>

        <a href="{{ route('admin.laporan') }}"
           class="nav-item {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="18" y1="20" x2="18" y2="10"/>
                <line x1="12" y1="20" x2="12" y2="4"/>
                <line x1="6"  y1="20" x2="6"  y2="14"/>
            </svg>
            <span class="nav-label">Laporan</span>
        </a>

        <a href="{{ route('admin.pengeluaran') }}"
           class="nav-item {{ request()->routeIs('admin.pengeluaran*') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
            <span class="nav-label">Pengeluaran</span>
        </a>

        <a href="{{ route('admin.pengaturan') }}"
           class="nav-item {{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
            </svg>
            <span class="nav-label">Pengaturan</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="nav-item" onclick="toggleMode()" style="cursor:pointer;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <span class="nav-label">Mode Tampilan</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item logout">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span class="nav-label">Keluar</span>
            </button>
        </form>
    </div>
</aside>

{{-- MAIN --}}
<div class="main">
    {{-- TOPBAR --}}
    <div class="topbar">
        <div class="page-title">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-sub', '')</p>
        </div>
        <div class="topbar-right">
            <button class="notif-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </button>
            <div class="clock-box">
                <div class="clock-time" id="clock">--:--:--</div>
                <div class="clock-zone">WIB</div>
            </div>
            <div class="user-badge">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name,0,2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- PAGE CONTENT --}}
    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">⚠️ {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</div>

{{-- TOAST --}}
<div class="toast" id="toast">
    <span class="toast-icon">✅</span>
    <span class="toast-msg">Berhasil!</span>
</div>

<script>
function updateClock() {
    const now = new Date();
    document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID',{hour12:false});
}
setInterval(updateClock, 1000); updateClock();

function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const ic = document.getElementById('toggle-icon');
    sb.classList.toggle('collapsed');
    ic.style.transform = sb.classList.contains('collapsed') ? 'rotate(180deg)' : '';
}
function toggleMode() {
    document.body.style.filter = document.body.style.filter ? '' : 'invert(1) hue-rotate(180deg)';
}
function showToast(msg, type='success') {
    const t = document.getElementById('toast');
    t.querySelector('.toast-msg').textContent = msg;
    t.querySelector('.toast-icon').textContent = type==='success' ? '✅' : '⚠️';
    t.className = 'toast show' + (type==='error' ? ' error' : '');
    setTimeout(() => t.classList.remove('show'), 3000);
}
</script>
@stack('scripts')
</body>
</html>
