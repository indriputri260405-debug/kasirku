<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Kasir') — Kasirku</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brown:    #5c1a0e;
            --brown-lt: #7a2518;
            --cream:    #fdf6f0;
            --muted:    #f0e8e2;
            --border:   #e2d5cc;
            --text:     #1a0a08;
            --text-muted:#8a7570;
            --blue:     #3b82f6;
            --green:    #16a34a;
            --red:      #dc2626;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--cream); color:var(--text);
            height:100vh; overflow:hidden; display:flex;
        }

        /* SIDEBAR */
        .sidebar {
            width:240px; background:var(--brown);
            display:flex; flex-direction:column; flex-shrink:0;
            transition:width 0.3s ease; overflow:hidden;
        }
        .sidebar.collapsed { width:64px; }
        .sidebar-brand {
            padding:18px 14px; display:flex; align-items:center; gap:10px;
            border-bottom:1px solid rgba(255,255,255,0.08); flex-shrink:0;
        }
        .brand-icon {
            width:36px; height:36px; border-radius:10px;
            background:rgba(255,255,255,0.15);
            display:flex; align-items:center; justify-content:center;
            font-size:1.1rem; flex-shrink:0;
        }
        .brand-text strong { color:#fff; font-size:0.9rem; white-space:nowrap; display:block; }
        .brand-text span   { color:rgba(255,255,255,0.5); font-size:0.72rem; white-space:nowrap; }
        .sidebar-toggle {
            margin:10px 10px 4px; background:rgba(255,255,255,0.08);
            border:none; border-radius:8px; color:rgba(255,255,255,0.6);
            cursor:pointer; padding:7px;
            display:flex; align-items:center; justify-content:center;
            transition:background 0.2s; flex-shrink:0;
        }
        .sidebar-toggle:hover { background:rgba(255,255,255,0.15); color:#fff; }
        .sidebar-nav { flex:1; padding:6px 8px; }
        .nav-item {
            display:flex; align-items:center; gap:11px;
            padding:10px 10px; border-radius:10px;
            color:rgba(255,255,255,0.65);
            text-decoration:none; font-size:0.85rem; font-weight:500;
            transition:all 0.18s; white-space:nowrap; overflow:hidden;
            cursor:pointer; border:none; background:none; width:100%; text-align:left;
        }
        .nav-item:hover  { background:rgba(255,255,255,0.1); color:#fff; }
        .nav-item.active { background:rgba(255,255,255,0.18); color:#fff; font-weight:700; }
        .nav-item svg    { flex-shrink:0; }
        .nav-item.logout { color:#fca5a5; }
        .nav-item.logout:hover { background:rgba(220,38,38,0.2); }
        .sidebar-footer {
            padding:8px; border-top:1px solid rgba(255,255,255,0.08); flex-shrink:0;
        }
        .sidebar.collapsed .nav-label,
        .sidebar.collapsed .brand-text { display:none; }

        /* MAIN */
        .main { flex:1; display:flex; flex-direction:column; overflow:hidden; }

        /* TOPBAR */
        .topbar {
            height:64px; background:#fff;
            border-bottom:1px solid var(--border);
            padding:0 24px;
            display:flex; align-items:center; justify-content:space-between; flex-shrink:0;
        }
        .topbar-left h1 { font-size:1.15rem; font-weight:800; }
        .topbar-left p  { font-size:0.78rem; color:var(--text-muted); margin-top:1px; }
        .topbar-right   { display:flex; align-items:center; gap:14px; }
        .clock-box { background:var(--muted); padding:6px 12px; border-radius:10px; text-align:right; }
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

        /* CONTENT */
        .content-area { flex:1; display:flex; overflow:hidden; }

        /* PRODUCT PANEL */
        .product-panel {
            flex:1; display:flex; flex-direction:column;
            overflow:hidden; padding:20px; gap:16px;
        }
        .search-bar {
            display:flex; align-items:center; gap:12px;
            background:#fff; border:1.5px solid var(--border);
            border-radius:12px; padding:10px 16px; transition:border-color 0.2s;
        }
        .search-bar:focus-within { border-color:var(--brown); }
        .search-bar input {
            flex:1; border:none; outline:none;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.9rem; background:transparent; color:var(--text);
        }
        .search-bar input::placeholder { color:var(--text-muted); }
        .search-shortcut {
            background:var(--muted); color:var(--text-muted);
            padding:2px 8px; border-radius:5px; font-size:0.72rem; font-weight:600;
        }
        .category-tabs { display:flex; gap:8px; flex-wrap:wrap; }
        .cat-btn {
            padding:8px 18px; border-radius:20px;
            border:1.5px solid var(--border);
            background:#fff; color:var(--text-muted);
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.83rem; font-weight:600; cursor:pointer; transition:all 0.2s;
        }
        .cat-btn:hover  { border-color:var(--brown); color:var(--brown); }
        .cat-btn.active { background:var(--brown); color:#fff; border-color:var(--brown); }
        .product-grid {
            display:grid; grid-template-columns:repeat(auto-fill,minmax(185px,1fr));
            gap:14px; overflow-y:auto; padding-bottom:8px;
        }
        .product-card {
            background:#fff; border-radius:14px;
            border:1.5px solid var(--border); overflow:hidden;
            cursor:pointer; transition:all 0.2s; position:relative;
        }
        .product-card:hover { border-color:var(--brown); box-shadow:0 4px 16px rgba(92,26,14,0.12); transform:translateY(-2px); }
        .product-card.low-stock { border-color:#fbbf24; }
        .product-img {
            width:100%; height:130px; background:var(--muted);
            display:flex; align-items:center; justify-content:center;
            overflow:hidden; position:relative;
        }
        .product-img img { width:100%; height:100%; object-fit:cover; }
        .product-img .no-img { font-size:2.5rem; }
        .cat-badge {
            position:absolute; top:8px; right:8px;
            padding:3px 10px; border-radius:20px;
            font-size:0.68rem; font-weight:700; color:#fff;
        }
        .cat-badge.makanan { background:#92400e; }
        .cat-badge.minuman { background:#1e40af; }
        .cat-badge.lainnya { background:#065f46; }
        .product-info { padding:12px; }
        .product-name  { font-size:0.85rem; font-weight:700; line-height:1.3; margin-bottom:2px; }
        .product-code  { font-size:0.7rem; color:var(--text-muted); margin-bottom:8px; }
        .product-bottom { display:flex; align-items:center; justify-content:space-between; }
        .product-price  { font-size:0.9rem; font-weight:800; color:var(--brown); }
        .product-stock  { font-size:0.7rem; color:var(--text-muted); margin-top:2px; }
        .product-stock.low { color:var(--red); font-weight:600; }
        .add-btn {
            width:32px; height:32px; background:var(--brown); color:#fff;
            border:none; border-radius:8px; cursor:pointer;
            font-size:1.2rem; display:flex; align-items:center; justify-content:center;
            transition:background 0.2s,transform 0.1s; flex-shrink:0;
        }
        .add-btn:hover  { background:var(--brown-lt); }
        .add-btn:active { transform:scale(0.92); }

        /* PAYMENT PANEL */
        .payment-panel {
            width:300px; background:#fff;
            border-left:1px solid var(--border);
            display:flex; flex-direction:column; flex-shrink:0;
        }
        .payment-header { padding:20px 20px 16px; border-bottom:1px solid var(--border); }
        .payment-header h2 { font-size:1rem; font-weight:800; }
        .cart-section { flex:1; overflow-y:auto; padding:16px 20px; }
        .cart-label { font-size:0.75rem; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:10px; }
        .cart-empty {
            display:flex; flex-direction:column; align-items:center; justify-content:center;
            padding:30px 20px; text-align:center; color:var(--text-muted);
            background:var(--muted); border-radius:12px;
        }
        .cart-empty svg { opacity:0.35; margin-bottom:8px; }
        .cart-empty p   { font-size:0.8rem; }
        .cart-item {
            display:flex; align-items:center; gap:10px;
            padding:10px 0; border-bottom:1px solid var(--muted);
            animation:slideIn 0.2s ease;
        }
        @keyframes slideIn { from{opacity:0;transform:translateX(10px)} to{opacity:1;transform:translateX(0)} }
        .cart-item-name  { font-size:0.82rem; font-weight:600; flex:1; }
        .cart-item-price { font-size:0.75rem; color:var(--text-muted); }
        .qty-ctrl { display:flex; align-items:center; gap:6px; }
        .qty-btn {
            width:24px; height:24px; border:1.5px solid var(--border);
            background:#fff; border-radius:6px; cursor:pointer; font-size:0.9rem;
            display:flex; align-items:center; justify-content:center;
            transition:all 0.15s; color:var(--text);
        }
        .qty-btn:hover  { border-color:var(--brown); color:var(--brown); }
        .qty-btn.remove { border-color:#fca5a5; color:var(--red); }
        .qty-num { font-size:0.85rem; font-weight:700; min-width:20px; text-align:center; }

        /* SUMMARY */
        .summary-section { padding:16px 20px; border-top:1px solid var(--border); }
        .summary-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
        .summary-label { font-size:0.82rem; color:var(--text-muted); }
        .summary-value { font-size:0.82rem; font-weight:600; }
        .discount-row  { display:flex; align-items:center; gap:8px; margin-bottom:10px; }
        .discount-row label { font-size:0.82rem; color:var(--text-muted); }
        .discount-type {
            padding:4px 10px; border:1.5px solid var(--border); border-radius:8px;
            font-size:0.78rem; font-family:'Plus Jakarta Sans',sans-serif;
            background:#fff; cursor:pointer; outline:none;
        }
        .discount-input {
            flex:1; padding:4px 10px; border:1.5px solid var(--border);
            border-radius:8px; font-size:0.82rem;
            font-family:'Plus Jakarta Sans',sans-serif; outline:none; text-align:right;
        }
        .discount-input:focus { border-color:var(--brown); }
        .ppn-row  { display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; }
        .ppn-left { display:flex; align-items:center; gap:8px; }
        .ppn-label { font-size:0.82rem; color:var(--text-muted); }
        .toggle   { position:relative; width:36px; height:20px; cursor:pointer; }
        .toggle input { display:none; }
        .toggle-track { width:36px; height:20px; border-radius:10px; background:var(--border); transition:background 0.2s; display:block; }
        .toggle input:checked + .toggle-track { background:var(--brown); }
        .toggle-thumb { position:absolute; top:3px; left:3px; width:14px; height:14px; border-radius:50%; background:#fff; transition:transform 0.2s; pointer-events:none; }
        .toggle input:checked ~ .toggle-thumb { transform:translateX(16px); }
        .divider { height:1px; background:var(--border); margin:12px 0; }
        .total-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; }
        .total-label { font-size:0.9rem; font-weight:700; }
        .total-value { font-size:1.3rem; font-weight:800; color:var(--brown); }
        .payment-methods { display:flex; gap:6px; margin-bottom:14px; }
        .pay-method {
            flex:1; padding:8px 4px; border:1.5px solid var(--border);
            border-radius:10px; background:#fff; cursor:pointer;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.75rem; font-weight:600; color:var(--text-muted);
            display:flex; align-items:center; justify-content:center; gap:4px; transition:all 0.2s;
        }
        .pay-method:hover  { border-color:var(--brown); color:var(--brown); }
        .pay-method.active { border-color:var(--brown); background:var(--brown); color:#fff; }
        .btn-bayar {
            width:100%; padding:14px; background:var(--brown); color:#fff;
            border:none; border-radius:12px; cursor:pointer;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.95rem; font-weight:800; transition:background 0.2s,transform 0.1s;
        }
        .btn-bayar:hover:not(:disabled)  { background:var(--brown-lt); }
        .btn-bayar:active:not(:disabled) { transform:scale(0.98); }
        .btn-bayar:disabled { background:var(--border); color:var(--text-muted); cursor:not-allowed; }
        .btn-hapus {
            width:100%; padding:10px; background:#fff; color:var(--text-muted);
            border:1.5px solid var(--border); border-radius:12px; cursor:pointer;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.82rem; font-weight:600; margin-top:8px;
            display:flex; align-items:center; justify-content:center; gap:6px; transition:all 0.2s;
        }
        .btn-hapus:hover { border-color:var(--red); color:var(--red); }

        /* MODAL */
        .modal-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,0.5); z-index:100;
            align-items:center; justify-content:center;
        }
        .modal-overlay.show { display:flex; }
        .modal {
            background:#fff; border-radius:20px; padding:32px; width:420px;
            animation:popIn 0.25s ease;
        }
        @keyframes popIn { from{opacity:0;transform:scale(0.92)} to{opacity:1;transform:scale(1)} }
        .modal h3 { font-size:1.1rem; font-weight:800; margin-bottom:20px; }
        .modal-row {
            display:flex; justify-content:space-between;
            padding:8px 0; border-bottom:1px solid var(--muted); font-size:0.88rem;
        }
        .modal-total {
            display:flex; justify-content:space-between; padding:14px 0;
            font-weight:800; font-size:1rem;
            border-top:2px solid var(--border); margin-top:4px;
        }
        .modal-total span:last-child { color:var(--brown); font-size:1.2rem; }
        .tunai-input-label { font-size:0.82rem; font-weight:700; color:var(--text-muted); margin:16px 0 6px; }
        .tunai-input {
            width:100%; padding:12px 16px; border:2px solid var(--border);
            border-radius:12px; font-size:1.1rem; font-weight:700;
            font-family:'Plus Jakarta Sans',sans-serif; outline:none; text-align:right;
        }
        .tunai-input:focus { border-color:var(--brown); }
        .kembalian-box {
            background:#f0fdf4; border:1.5px solid #86efac;
            border-radius:12px; padding:12px 16px;
            display:flex; justify-content:space-between; margin-top:10px;
        }
        .kembalian-box span   { font-size:0.85rem; color:var(--green); font-weight:600; }
        .kembalian-box strong { font-size:1rem;    color:var(--green); font-weight:800; }
        .modal-actions { display:flex; gap:10px; margin-top:20px; }
        .btn-batal {
            flex:1; padding:12px; background:#fff; border:1.5px solid var(--border);
            border-radius:12px; cursor:pointer;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.88rem; font-weight:700; color:var(--text-muted); transition:all 0.2s;
        }
        .btn-batal:hover { border-color:var(--red); color:var(--red); }
        .btn-konfirmasi {
            flex:2; padding:12px; background:var(--brown); color:#fff;
            border:none; border-radius:12px; cursor:pointer;
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:0.88rem; font-weight:800; transition:background 0.2s;
        }
        .btn-konfirmasi:hover:not(:disabled)  { background:var(--brown-lt); }
        .btn-konfirmasi:disabled { background:var(--border); cursor:not-allowed; }

        /* TOAST */
        .toast {
            position:fixed; top:20px; right:20px;
            background:#fff; border:1.5px solid #86efac;
            border-radius:14px; padding:14px 20px;
            display:flex; align-items:center; gap:12px;
            box-shadow:0 8px 32px rgba(0,0,0,0.12);
            z-index:200; transform:translateX(120%);
            transition:transform 0.35s cubic-bezier(0.34,1.56,0.64,1);
            min-width:220px;
        }
        .toast.show  { transform:translateX(0); }
        .toast.error { border-color:#fca5a5; }
        .toast-icon  { font-size:1.4rem; }
        .toast-msg   { font-size:0.85rem; font-weight:700; color:var(--green); }
        .toast.error .toast-msg { color:var(--red); }

        ::-webkit-scrollbar { width:4px; }
        ::-webkit-scrollbar-track { background:transparent; }
        ::-webkit-scrollbar-thumb { background:var(--border); border-radius:4px; }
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
        <a href="{{ route('kasir.index') }}" class="nav-item active">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            <span class="nav-label">Kasir</span>
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="nav-item" onclick="toggleMode()">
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
    <div class="topbar">
        <div class="topbar-left">
            <h1>Kasir</h1>
            <p>Cafe Kopitiam Sorjam</p>
        </div>
        <div class="topbar-right">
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

    <div class="content-area">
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
    document.getElementById('clock').textContent =
        new Date().toLocaleTimeString('id-ID',{hour12:false});
}
setInterval(updateClock,1000); updateClock();

function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const ic = document.getElementById('toggle-icon');
    sb.classList.toggle('collapsed');
    ic.style.transform = sb.classList.contains('collapsed') ? 'rotate(180deg)' : '';
}
function toggleMode() {
    document.body.style.filter = document.body.style.filter ? '' : 'invert(1) hue-rotate(180deg)';
}
</script>
@stack('scripts')
</body>
</html>
