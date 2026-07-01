@extends('kasir.layout')
@section('title','Kasir')

@push('styles')
<style>
/* ── RIPPLE ── */
.ripple-host { position:relative; overflow:hidden; }
.ripple {
    position:absolute; border-radius:50%;
    background:rgba(255,255,255,0.35);
    transform:scale(0); animation:ripple-anim 0.55s linear;
    pointer-events:none;
}
@keyframes ripple-anim { to { transform:scale(4); opacity:0; } }

/* ── STRUK MODAL ── */
.struk-overlay {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,0.6); z-index:200;
    align-items:center; justify-content:center;
    backdrop-filter:blur(4px);
}
.struk-overlay.show { display:flex; animation:fadeIn 0.2s ease; }
@keyframes fadeIn { from{opacity:0} to{opacity:1} }

.struk-wrapper {
    display:flex; gap:24px; align-items:flex-start;
    animation:slideUp 0.3s cubic-bezier(0.34,1.56,0.64,1);
}
@keyframes slideUp {
    from { opacity:0; transform:translateY(30px); }
    to   { opacity:1; transform:translateY(0); }
}

/* ── STRUK PAPER ── */
.struk-paper {
    width:302px;
    background:#fff;
    border-radius:4px 4px 0 0;
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
    font-family:'Courier New',Courier,monospace;
    position:relative;
    flex-shrink:0;
}
.struk-paper::after {
    content:'';
    display:block;
    background:
        linear-gradient(135deg, #fff 33.33%, transparent 33.33%) 0 0,
        linear-gradient(225deg, #fff 33.33%, transparent 33.33%) 0 0,
        linear-gradient(315deg, #fff 33.33%, transparent 33.33%) 0 0,
        linear-gradient(45deg,  #fff 33.33%, transparent 33.33%) 0 0;
    background-size:12px 12px;
    background-color:#e5e5e5;
    height:12px;
    border-top:none;
}
.struk-inner { padding:20px 18px 16px; }
.struk-header { text-align:center; margin-bottom:14px; }
.struk-logo   { font-size:1.3rem; font-weight:900; letter-spacing:2px; color:#1a0a08; }
.struk-sub    { font-size:0.72rem; color:#555; margin-top:2px; }
.struk-meta   { font-size:0.7rem; color:#666; margin-top:6px; line-height:1.6; }
.struk-divider {
    border:none; border-top:1px dashed #bbb;
    margin:10px 0;
}
.struk-items  { font-size:0.75rem; }
.struk-item   {
    display:flex; justify-content:space-between;
    padding:3px 0; color:#222;
}
.struk-item-name { flex:1; padding-right:8px; }
.struk-item-qty  { color:#666; min-width:32px; text-align:center; }
.struk-item-price{ min-width:72px; text-align:right; font-weight:600; }

.struk-summary { font-size:0.75rem; }
.struk-row {
    display:flex; justify-content:space-between;
    padding:3px 0; color:#444;
}
.struk-row.total {
    font-size:0.9rem; font-weight:900; color:#1a0a08;
    border-top:1px solid #333; margin-top:6px; padding-top:8px;
}
.struk-row.kembalian { color:#16a34a; font-weight:700; }
.struk-footer {
    text-align:center; font-size:0.68rem;
    color:#888; margin-top:12px; line-height:1.7;
}
.struk-barcode {
    display:flex; justify-content:center;
    gap:1px; margin:10px 0 6px;
}
.struk-barcode span {
    background:#222;
    display:inline-block;
    height:28px;
}

/* ── PRINTER PANEL ── */
.printer-panel {
    background:#1a1a2e; border-radius:16px;
    padding:22px; width:260px;
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
    color:#fff;
    flex-shrink:0;
}
.printer-title {
    font-size:0.85rem; font-weight:800;
    margin-bottom:16px; color:#e2d5cc;
    display:flex; align-items:center; gap:8px;
}
.printer-option {
    display:flex; align-items:center; gap:12px;
    padding:12px 14px; border-radius:12px;
    border:1.5px solid rgba(255,255,255,0.1);
    margin-bottom:8px; cursor:pointer;
    transition:all 0.2s; position:relative;
    overflow:hidden;
}
.printer-option:hover { border-color:rgba(255,255,255,0.3); background:rgba(255,255,255,0.05); }
.printer-option.selected { border-color:#5c1a0e; background:rgba(92,26,14,0.3); }
.printer-option.selected::before {
    content:'✓';
    position:absolute; top:8px; right:10px;
    font-size:0.75rem; color:#fca5a5; font-weight:700;
}
.printer-icon {
    width:36px; height:36px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.3rem; flex-shrink:0;
    background:rgba(255,255,255,0.08);
}
.printer-name { font-size:0.82rem; font-weight:700; }
.printer-desc { font-size:0.68rem; color:#888; margin-top:1px; }

.printer-size-label {
    font-size:0.72rem; color:#888; font-weight:600;
    text-transform:uppercase; letter-spacing:0.5px;
    margin:14px 0 8px;
}
.size-tabs { display:flex; gap:6px; }
.size-tab {
    flex:1; padding:7px; border-radius:8px;
    border:1.5px solid rgba(255,255,255,0.1);
    background:none; color:#888; cursor:pointer;
    font-size:0.75rem; font-weight:600;
    font-family:'Plus Jakarta Sans',sans-serif;
    transition:all 0.2s;
}
.size-tab:hover  { border-color:rgba(255,255,255,0.3); color:#fff; }
.size-tab.active { border-color:#5c1a0e; background:rgba(92,26,14,0.3); color:#fca5a5; }

.btn-print {
    width:100%; padding:13px; margin-top:16px;
    background:linear-gradient(135deg,#5c1a0e,#7a2518);
    color:#fff; border:none; border-radius:12px; cursor:pointer;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:0.88rem; font-weight:800;
    display:flex; align-items:center; justify-content:center; gap:8px;
    transition:all 0.2s; letter-spacing:0.3px;
    box-shadow:0 4px 20px rgba(92,26,14,0.4);
}
.btn-print:hover { transform:translateY(-1px); box-shadow:0 6px 24px rgba(92,26,14,0.5); }
.btn-print:active { transform:translateY(0); }

.btn-close-struk {
    width:100%; padding:10px; margin-top:8px;
    background:rgba(255,255,255,0.05); color:#888;
    border:1.5px solid rgba(255,255,255,0.1); border-radius:12px; cursor:pointer;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:0.8rem; font-weight:600; transition:all 0.2s;
}
.btn-close-struk:hover { color:#fff; border-color:rgba(255,255,255,0.3); }

/* ── KONFIRMASI BAYAR ── */
.modal-overlay {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,0.5); z-index:100;
    align-items:center; justify-content:center;
    backdrop-filter:blur(3px);
}
.modal-overlay.show { display:flex; }
.modal {
    background:#fff; border-radius:24px; padding:28px; width:420px;
    animation:popIn 0.25s cubic-bezier(0.34,1.56,0.64,1);
    max-height:90vh; overflow-y:auto;
    box-shadow:0 30px 80px rgba(0,0,0,0.25);
}
@keyframes popIn {
    from { opacity:0; transform:scale(0.9) translateY(10px); }
    to   { opacity:1; transform:scale(1) translateY(0); }
}
.modal-header { display:flex; align-items:center; gap:12px; margin-bottom:20px; }
.modal-header-icon {
    width:44px; height:44px; border-radius:14px;
    background:var(--brown-xlt); display:flex; align-items:center;
    justify-content:center; font-size:1.4rem; flex-shrink:0;
}
.modal h3 { font-size:1.05rem; font-weight:800; }
.modal-sub { font-size:0.78rem; color:var(--text-muted); margin-top:2px; }
.modal-items-list {
    background:var(--muted); border-radius:14px; padding:12px 14px;
    margin-bottom:16px; max-height:160px; overflow-y:auto;
}
.modal-row {
    display:flex; justify-content:space-between; align-items:center;
    padding:6px 0; font-size:0.84rem;
    border-bottom:1px solid var(--border);
}
.modal-row:last-child { border:none; padding-bottom:0; }
.modal-row-name { flex:1; font-weight:600; }
.modal-row-qty  { color:var(--text-muted); font-size:0.78rem; margin:0 12px; }
.modal-row-price{ font-weight:700; }

.modal-summary { margin-bottom:16px; }
.modal-sum-row {
    display:flex; justify-content:space-between;
    padding:6px 0; font-size:0.84rem;
    border-bottom:1px solid var(--muted);
}
.modal-sum-row:last-child { border:none; }
.modal-sum-label { color:var(--text-muted); }
.modal-sum-value { font-weight:600; }
.modal-total-row {
    display:flex; justify-content:space-between;
    padding:12px 16px; background:var(--brown-xlt);
    border-radius:12px; margin-bottom:16px;
}
.modal-total-label { font-size:0.9rem; font-weight:800; }
.modal-total-value { font-size:1.2rem; font-weight:800; color:var(--brown); }

.tunai-input-label { font-size:0.8rem; font-weight:700; color:var(--text-muted); margin-bottom:7px; display:block; }
.tunai-wrap { position:relative; margin-bottom:10px; }
.tunai-prefix {
    position:absolute; left:14px; top:50%; transform:translateY(-50%);
    font-size:0.85rem; font-weight:700; color:var(--text-muted);
}
.tunai-input {
    width:100%; padding:13px 14px 13px 48px;
    border:2px solid var(--border); border-radius:14px;
    font-size:1.05rem; font-weight:800;
    font-family:'Plus Jakarta Sans',sans-serif;
    outline:none; transition:border-color 0.2s;
    color:var(--text);
}
.tunai-input:focus { border-color:var(--brown); }
.quick-amounts {
    display:flex; gap:6px; margin-bottom:14px; flex-wrap:wrap;
}
.quick-btn {
    padding:6px 12px; border-radius:8px;
    border:1.5px solid var(--border); background:#fff;
    font-size:0.75rem; font-weight:700;
    cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif;
    color:var(--text-md); transition:all 0.2s;
}
.quick-btn:hover { border-color:var(--brown); color:var(--brown); background:var(--brown-xlt); }

.kembalian-box {
    border-radius:12px; padding:12px 16px;
    display:flex; justify-content:space-between; align-items:center;
    margin-bottom:4px; transition:all 0.3s;
}
.kembalian-box.ok    { background:#f0fdf4; border:1.5px solid #86efac; }
.kembalian-box.kurang{ background:#fff1f2; border:1.5px solid #fca5a5; }
.kembalian-label { font-size:0.82rem; font-weight:600; }
.kembalian-val   { font-size:1rem; font-weight:800; }
.kembalian-box.ok .kembalian-label,
.kembalian-box.ok .kembalian-val   { color:var(--green); }
.kembalian-box.kurang .kembalian-label,
.kembalian-box.kurang .kembalian-val { color:var(--red); }

.modal-actions { display:flex; gap:10px; margin-top:18px; }
.btn-batal {
    flex:1; padding:13px; background:#fff;
    border:1.5px solid var(--border); border-radius:14px; cursor:pointer;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:0.85rem; font-weight:700; color:var(--text-muted);
    transition:all 0.2s;
}
.btn-batal:hover { border-color:var(--red); color:var(--red); }
.btn-konfirmasi {
    flex:2; padding:13px;
    background:linear-gradient(135deg,var(--brown),var(--brown-lt));
    color:#fff; border:none; border-radius:14px; cursor:pointer;
    font-family:'Plus Jakarta Sans',sans-serif;
    font-size:0.88rem; font-weight:800;
    display:flex; align-items:center; justify-content:center; gap:8px;
    transition:all 0.2s;
    box-shadow:0 4px 16px rgba(92,26,14,0.3);
}
.btn-konfirmasi:hover:not(:disabled) { transform:translateY(-1px); box-shadow:0 6px 20px rgba(92,26,14,0.4); }
.btn-konfirmasi:disabled { background:var(--border); color:var(--text-muted); cursor:not-allowed; box-shadow:none; }

/* ── SUCCESS ANIMATION ── */
.success-overlay {
    display:none; position:fixed; inset:0;
    background:rgba(0,0,0,0.7); z-index:150;
    align-items:center; justify-content:center;
    flex-direction:column; gap:16px;
    backdrop-filter:blur(6px);
}
.success-overlay.show { display:flex; }
.success-circle {
    width:100px; height:100px; border-radius:50%;
    background:linear-gradient(135deg,#16a34a,#15803d);
    display:flex; align-items:center; justify-content:center;
    font-size:2.8rem;
    animation:successPop 0.5s cubic-bezier(0.34,1.56,0.64,1);
    box-shadow:0 0 0 0 rgba(22,163,74,0.4);
}
@keyframes successPop {
    from { transform:scale(0); opacity:0; }
    to   { transform:scale(1); opacity:1; }
}
.success-pulse {
    animation:successPop 0.5s cubic-bezier(0.34,1.56,0.64,1),
               pulse 1s ease 0.5s infinite;
}
@keyframes pulse {
    0%   { box-shadow:0 0 0 0 rgba(22,163,74,0.5); }
    70%  { box-shadow:0 0 0 20px rgba(22,163,74,0); }
    100% { box-shadow:0 0 0 0 rgba(22,163,74,0); }
}
.success-text    { color:#fff; font-size:1.3rem; font-weight:800; text-align:center; }
.success-subtext { color:rgba(255,255,255,0.6); font-size:0.88rem; text-align:center; }

/* ── PRINT STYLES ── */
@media print {
    * { visibility:hidden; }
    #print-area, #print-area * { visibility:visible; }
    #print-area {
        position:fixed; top:0; left:0;
        width:auto; height:auto;
        margin:0; padding:0;
        font-family:'Courier New',Courier,monospace;
    }
    body { margin:0; padding:0; }
}

/* ── 58mm print size ── */
.print-58 #print-area { width:58mm; font-size:8pt; }
/* ── 80mm print size ── */
.print-80 #print-area { width:80mm; font-size:9pt; }
/* ── A4 print size ── */
.print-a4 #print-area { width:210mm; font-size:10pt; padding:20mm; }
</style>
@endpush

@section('content')

{{-- ── PRODUCT PANEL ── --}}
<div class="product-panel">
    <div class="search-bar">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8a7570" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input type="text" id="search-input" placeholder="Cari produk (F2)" oninput="filterProducts()">
        <span class="search-shortcut">F2</span>
    </div>

    <div class="category-tabs">
        <button class="cat-btn active" onclick="filterCategory('semua',this)">Semua produk</button>
        <button class="cat-btn" onclick="filterCategory('makanan',this)">Makanan</button>
        <button class="cat-btn" onclick="filterCategory('minuman',this)">Minuman</button>
        <button class="cat-btn" onclick="filterCategory('lainnya',this)">Lainnya</button>
    </div>

    <div class="product-grid" id="product-grid">
        @foreach($products as $product)
        <div class="product-card ripple-host {{ $product->stok <= 5 ? 'low-stock' : '' }}"
             data-id="{{ $product->id }}"
             data-category="{{ strtolower($product->kategori) }}"
             data-name="{{ strtolower($product->nama) }}"
             onclick="addToCart({{ $product->id }},'{{ addslashes($product->nama) }}',{{ $product->harga }},{{ $product->stok }}, this)">
            <div class="product-img">
                @if($product->gambar)
                    <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama }}" loading="lazy">
                @else
                    <span class="no-img">☕</span>
                @endif
                <span class="cat-badge {{ strtolower($product->kategori) }}">{{ ucfirst($product->kategori) }}</span>
                @if($product->stok <= 5)
                <span style="position:absolute;bottom:6px;left:6px;background:#dc2626;color:#fff;font-size:0.6rem;font-weight:700;padding:2px 6px;border-radius:6px">
                    Stok menipis!
                </span>
                @endif
            </div>
            <div class="product-info">
                <div class="product-name">{{ $product->nama }}</div>
                <div class="product-code">{{ $product->kode }}</div>
                <div class="product-bottom">
                    <div>
                        <div class="product-price">Rp {{ number_format($product->harga,0,',','.') }}</div>
                        <div class="product-stock {{ $product->stok <= 5 ? 'low' : '' }}">Stok: {{ $product->stok }}</div>
                    </div>
                    <button class="add-btn ripple-host"
                        onclick="event.stopPropagation();addToCart({{ $product->id }},'{{ addslashes($product->nama) }}',{{ $product->harga }},{{ $product->stok }}, this)">
                        +
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- ── PAYMENT PANEL ── --}}
<div class="payment-panel">
    <div class="payment-header">
        <h2>Ringkasan Pembayaran</h2>
    </div>

    <div class="cart-section">
        <div class="cart-label">Item Dipilih <span id="cart-count" style="background:var(--brown);color:#fff;border-radius:20px;padding:1px 7px;font-size:0.65rem;margin-left:4px;display:none">0</span></div>
        <div class="cart-empty" id="cart-empty">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            <p>Keranjang masih kosong</p>
        </div>
        <div id="cart-items"></div>
    </div>

    <div class="summary-section">
        <div class="summary-row">
            <span class="summary-label">Sub total</span>
            <span class="summary-value" id="subtotal">Rp 0</span>
        </div>
        <div class="discount-row">
            <label>Diskon (F7)</label>
            <select class="discount-type" id="discount-type" onchange="calcTotal()">
                <option value="persen">%</option>
                <option value="nominal">Rp</option>
            </select>
            <input type="number" class="discount-input" id="discount-val" value="0" min="0" oninput="calcTotal()">
        </div>
        <div class="ppn-row">
            <div class="ppn-left">
                <span class="ppn-label">PPN 11%</span>
                <label class="toggle">
                    <input type="checkbox" id="ppn-toggle" onchange="calcTotal()">
                    <span class="toggle-track"></span>
                    <span class="toggle-thumb"></span>
                </label>
            </div>
            <span class="summary-value" id="ppn-val">Rp 0</span>
        </div>
        <div class="divider"></div>
        <div class="total-row">
            <span class="total-label">Total pembayaran</span>
            <span class="total-value" id="total-val">Rp 0</span>
        </div>
        <div class="payment-methods">
            <button class="pay-method active ripple-host" id="pay-tunai" onclick="setPayMethod('tunai',this)">💵 Tunai</button>
            <button class="pay-method ripple-host"        id="pay-qris"  onclick="setPayMethod('qris',this)">📱 QRIS</button>
            <button class="pay-method ripple-host"        id="pay-debit" onclick="setPayMethod('debit',this)">💳 Debit</button>
        </div>
        <button class="btn-bayar ripple-host" id="btn-bayar" onclick="openModal()" disabled>
            Bayar (F9)
        </button>
        <button class="btn-hapus" onclick="confirmClearCart()">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/>
            </svg>
            Hapus keranjang
        </button>
    </div>
</div>

{{-- ── MODAL KONFIRMASI BAYAR ── --}}
<div class="modal-overlay" id="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-header-icon">🧾</div>
            <div>
                <h3>Konfirmasi Pembayaran</h3>
                <div class="modal-sub" id="modal-metode-label">Metode: Tunai</div>
            </div>
        </div>

        <div class="modal-items-list" id="modal-items"></div>

        <div class="modal-summary" id="modal-summary"></div>

        <div class="modal-total-row">
            <span class="modal-total-label">Total Pembayaran</span>
            <span class="modal-total-value" id="modal-total">Rp 0</span>
        </div>

        <div id="tunai-section">
            <label class="tunai-input-label">Uang yang diterima</label>
            <div class="tunai-wrap">
                <span class="tunai-prefix">Rp</span>
                <input type="number" class="tunai-input" id="tunai-input" placeholder="0" oninput="calcKembalian()">
            </div>
            <div class="quick-amounts" id="quick-amounts"></div>
            <div class="kembalian-box ok" id="kembalian-box" style="display:none">
                <span class="kembalian-label" id="kembalian-label">Kembalian</span>
                <span class="kembalian-val"   id="kembalian-val">Rp 0</span>
            </div>
        </div>

        <div class="modal-actions">
            <button class="btn-batal" onclick="closeModal()">Batal</button>
            <button class="btn-konfirmasi ripple-host" id="btn-konfirmasi" onclick="konfirmasiBayar()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                Konfirmasi Bayar
            </button>
        </div>
    </div>
</div>

{{-- ── SUCCESS OVERLAY ── --}}
<div class="success-overlay" id="success-overlay">
    <div class="success-circle success-pulse">✓</div>
    <div class="success-text">Transaksi Berhasil!</div>
    <div class="success-subtext" id="success-no"></div>
</div>

{{-- ── STRUK MODAL ── --}}
<div class="struk-overlay" id="struk-overlay">
    <div class="struk-wrapper">

        {{-- STRUK PAPER --}}
        <div class="struk-paper" id="struk-paper">
            <div class="struk-inner" id="struk-inner">
                <div class="struk-header">
                    <div class="struk-logo">☕ KASIRKU</div>
                    <div class="struk-sub">Cafe Kopitiam Sorjam</div>
                    <div class="struk-meta">
                        Jl. Kopitiam No. 1, Batam<br>
                        Telp: 0812-3456-7890
                    </div>
                </div>
                <hr class="struk-divider">
                <div class="struk-meta" id="s-meta"></div>
                <hr class="struk-divider">
                <div class="struk-items" id="s-items"></div>
                <hr class="struk-divider">
                <div class="struk-summary" id="s-summary"></div>
                <hr class="struk-divider">
                <div class="struk-barcode" id="s-barcode"></div>
                <div class="struk-footer">
                    Terima kasih sudah berkunjung!<br>
                    Sampai jumpa lagi ☕<br>
                    <span id="s-no-footer" style="font-weight:700;color:#333"></span>
                </div>
            </div>
        </div>

        {{-- PRINTER PANEL --}}
        <div class="printer-panel">
            <div class="printer-title">
                🖨️ Pilih Mesin Print
            </div>

            <div class="printer-option selected" onclick="selectPrinter(this,'thermal')" data-printer="thermal">
                <div class="printer-icon">🧾</div>
                <div>
                    <div class="printer-name">Thermal Printer</div>
                    <div class="printer-desc">Struk POS standar</div>
                </div>
            </div>

            <div class="printer-option" onclick="selectPrinter(this,'dot')" data-printer="dot">
                <div class="printer-icon">🖨️</div>
                <div>
                    <div class="printer-name">Dot Matrix</div>
                    <div class="printer-desc">Printer jarum</div>
                </div>
            </div>

            <div class="printer-option" onclick="selectPrinter(this,'inkjet')" data-printer="inkjet">
                <div class="printer-icon">🖨️</div>
                <div>
                    <div class="printer-name">Inkjet / Laser</div>
                    <div class="printer-desc">Printer biasa / A4</div>
                </div>
            </div>

            <div class="printer-option" onclick="selectPrinter(this,'pdf')" data-printer="pdf">
                <div class="printer-icon">📄</div>
                <div>
                    <div class="printer-name">Simpan PDF</div>
                    <div class="printer-desc">Export ke file PDF</div>
                </div>
            </div>

            <div class="printer-size-label">Ukuran Kertas</div>
            <div class="size-tabs">
                <button class="size-tab active" onclick="selectSize(this,'58')">58mm</button>
                <button class="size-tab" onclick="selectSize(this,'80')">80mm</button>
                <button class="size-tab" onclick="selectSize(this,'a4')">A4</button>
            </div>

            <button class="btn-print ripple-host" onclick="doPrint()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak Sekarang
            </button>

            <button class="btn-close-struk" onclick="closeStruk()">
                Tutup / Lewati
            </button>
        </div>
    </div>
</div>

{{-- HIDDEN PRINT AREA --}}
<div id="print-area" style="display:none"></div>

@endsection

@push('scripts')
<script>
const CSRF = '{{ csrf_token() }}';

// ── STATE ─────────────────────────────────────────────────
let cart        = {};
let payMethod   = 'tunai';
let activeCategory = 'semua';
let lastTrxData = null;
let selectedPrinter = 'thermal';
let selectedSize    = '58';

// ── RIPPLE EFFECT ─────────────────────────────────────────
document.addEventListener('click', function(e) {
    const el = e.target.closest('.ripple-host');
    if (!el) return;
    const r   = document.createElement('span');
    const d   = Math.max(el.clientWidth, el.clientHeight);
    const rect = el.getBoundingClientRect();
    r.className = 'ripple';
    r.style.cssText = `width:${d}px;height:${d}px;left:${e.clientX-rect.left-d/2}px;top:${e.clientY-rect.top-d/2}px`;
    el.appendChild(r);
    setTimeout(() => r.remove(), 600);
});

// ── KEYBOARD ──────────────────────────────────────────────
document.addEventListener('keydown', e => {
    if (e.key === 'F2') { e.preventDefault(); document.getElementById('search-input').focus(); }
    if (e.key === 'F7') { e.preventDefault(); document.getElementById('discount-val').focus(); }
    if (e.key === 'F9') { e.preventDefault(); if (!document.getElementById('btn-bayar').disabled) openModal(); }
    if (e.key === 'Escape') { closeModal(); closeStruk(); }
});

// ── FILTER ────────────────────────────────────────────────
function filterCategory(cat, btn) {
    activeCategory = cat;
    document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    applyFilter();
}
function filterProducts() { applyFilter(); }
function applyFilter() {
    const q = document.getElementById('search-input').value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        const matchCat = activeCategory === 'semua' || card.dataset.category === activeCategory;
        const matchQ   = card.dataset.name.includes(q);
        card.style.display = (matchCat && matchQ) ? '' : 'none';
    });
}

// ── CART ──────────────────────────────────────────────────
function addToCart(id, name, price, stock, el) {
    if (cart[id]) {
        if (cart[id].qty >= stock) { showToast('Stok ' + name + ' tidak cukup!', 'error'); return; }
        cart[id].qty++;
    } else {
        cart[id] = { name, price, qty: 1, stock };
    }
    // Flash kartu produk
    const card = document.querySelector(`.product-card[data-id="${id}"]`);
    if (card) {
        card.style.transform = 'scale(0.96)';
        setTimeout(() => card.style.transform = '', 150);
    }
    renderCart();
    showToast(name + ' ditambahkan!', 'success', 1500);
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    renderCart();
}

function confirmClearCart() {
    if (Object.keys(cart).length === 0) return;
    if (confirm('Hapus semua item dari keranjang?')) clearCart();
}

function clearCart() {
    cart = {};
    document.getElementById('discount-val').value = 0;
    document.getElementById('ppn-toggle').checked = false;
    renderCart();
}

function renderCart() {
    const empty    = document.getElementById('cart-empty');
    const itemsEl  = document.getElementById('cart-items');
    const btnBayar = document.getElementById('btn-bayar');
    const countEl  = document.getElementById('cart-count');
    const keys     = Object.keys(cart);
    const totalQty = keys.reduce((s, id) => s + cart[id].qty, 0);

    empty.style.display  = keys.length ? 'none' : 'flex';
    countEl.style.display = keys.length ? 'inline' : 'none';
    countEl.textContent   = totalQty;

    itemsEl.innerHTML = '';
    keys.forEach(id => {
        const item = cart[id];
        const div  = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
            <div style="flex:1">
                <div class="cart-item-name">${item.name}</div>
                <div class="cart-item-price">Rp ${fmt(item.price)} × ${item.qty} = <strong>Rp ${fmt(item.price * item.qty)}</strong></div>
            </div>
            <div class="qty-ctrl">
                <button class="qty-btn remove" onclick="changeQty(${id},-1)">−</button>
                <span class="qty-num">${item.qty}</span>
                <button class="qty-btn" onclick="changeQty(${id},1)">+</button>
            </div>`;
        itemsEl.appendChild(div);
    });

    btnBayar.disabled = keys.length === 0;
    calcTotal();
}

// ── CALC ──────────────────────────────────────────────────
function calcTotal() {
    const subtotal  = getSubtotal();
    const { discount, ppn, total } = getDiscount(subtotal);
    document.getElementById('subtotal').textContent  = 'Rp ' + fmt(subtotal);
    document.getElementById('ppn-val').textContent   = 'Rp ' + fmt(ppn);
    document.getElementById('total-val').textContent = 'Rp ' + fmt(total);
}

function getSubtotal() {
    return Object.values(cart).reduce((s, i) => s + i.price * i.qty, 0);
}
function getDiscount(subtotal) {
    const discType  = document.getElementById('discount-type').value;
    const discVal   = parseFloat(document.getElementById('discount-val').value) || 0;
    const discount  = discType === 'persen' ? subtotal * discVal / 100 : discVal;
    const afterDisc = Math.max(0, subtotal - discount);
    const ppnOn     = document.getElementById('ppn-toggle').checked;
    const ppn       = ppnOn ? afterDisc * 0.11 : 0;
    return { discount, ppn, total: afterDisc + ppn };
}
function getValues() {
    const subtotal = getSubtotal();
    const { discount, ppn, total } = getDiscount(subtotal);
    return { subtotal, discount, ppn, total };
}

// ── PAYMENT METHOD ────────────────────────────────────────
function setPayMethod(m, btn) {
    payMethod = m;
    document.querySelectorAll('.pay-method').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
}

// ── MODAL KONFIRMASI ──────────────────────────────────────
function openModal() {
    const { subtotal, discount, ppn, total } = getValues();

    document.getElementById('modal-metode-label').textContent =
        'Metode: ' + payMethod.toUpperCase();

    // Items
    let html = '';
    Object.values(cart).forEach(i => {
        html += `<div class="modal-row">
            <span class="modal-row-name">${i.name}</span>
            <span class="modal-row-qty">×${i.qty}</span>
            <span class="modal-row-price">Rp ${fmt(i.price * i.qty)}</span>
        </div>`;
    });
    document.getElementById('modal-items').innerHTML = html;

    // Summary
    let sumHtml = `<div class="modal-sum-row"><span class="modal-sum-label">Subtotal</span><span class="modal-sum-value">Rp ${fmt(subtotal)}</span></div>`;
    if (discount > 0) sumHtml += `<div class="modal-sum-row"><span class="modal-sum-label">Diskon</span><span class="modal-sum-value" style="color:var(--green)">−Rp ${fmt(discount)}</span></div>`;
    if (ppn > 0)      sumHtml += `<div class="modal-sum-row"><span class="modal-sum-label">PPN 11%</span><span class="modal-sum-value">Rp ${fmt(ppn)}</span></div>`;
    document.getElementById('modal-summary').innerHTML = sumHtml;

    document.getElementById('modal-total').textContent = 'Rp ' + fmt(total);

    // Tunai quick amounts
    const tunaiSection = document.getElementById('tunai-section');
    tunaiSection.style.display = payMethod === 'tunai' ? '' : 'none';
    if (payMethod === 'tunai') {
        document.getElementById('tunai-input').value = '';
        document.getElementById('kembalian-box').style.display = 'none';
        // Generate quick amounts
        const amounts = [total, roundUp(total, 5000), roundUp(total, 10000), roundUp(total, 50000), roundUp(total, 100000)];
        const unique  = [...new Set(amounts)].slice(0, 4);
        document.getElementById('quick-amounts').innerHTML = unique.map(a =>
            `<button class="quick-btn" onclick="setTunai(${a})">Rp ${fmt(a)}</button>`
        ).join('');
    }

    document.getElementById('modal-overlay').classList.add('show');
    if (payMethod === 'tunai') setTimeout(() => document.getElementById('tunai-input').focus(), 100);
}

function roundUp(val, nearest) {
    return Math.ceil(val / nearest) * nearest;
}

function setTunai(amount) {
    document.getElementById('tunai-input').value = amount;
    calcKembalian();
}

function closeModal() {
    document.getElementById('modal-overlay').classList.remove('show');
}

function calcKembalian() {
    const { total } = getValues();
    const tunai  = parseFloat(document.getElementById('tunai-input').value) || 0;
    const kembal = tunai - total;
    const box    = document.getElementById('kembalian-box');

    if (tunai > 0) {
        box.style.display = 'flex';
        box.className = 'kembalian-box ' + (kembal >= 0 ? 'ok' : 'kurang');
        document.getElementById('kembalian-label').textContent = kembal >= 0 ? 'Kembalian' : 'Kurang bayar';
        document.getElementById('kembalian-val').textContent   = 'Rp ' + fmt(Math.abs(kembal));
    } else {
        box.style.display = 'none';
    }
}

// ── KONFIRMASI BAYAR ──────────────────────────────────────
async function konfirmasiBayar() {
    const { subtotal, discount, ppn, total } = getValues();
    const tunai = parseFloat(document.getElementById('tunai-input').value) || 0;

    if (payMethod === 'tunai' && tunai < total) {
        document.getElementById('tunai-input').style.borderColor = '#dc2626';
        setTimeout(() => document.getElementById('tunai-input').style.borderColor = '', 1500);
        showToast('Uang yang diterima kurang!', 'error');
        return;
    }

    const btn = document.getElementById('btn-konfirmasi');
    btn.disabled = true;
    btn.innerHTML = '<span style="animation:spin 1s linear infinite;display:inline-block">⟳</span> Menyimpan...';

    const items = Object.entries(cart).map(([id, item]) => ({ id: parseInt(id), qty: item.qty }));

    try {
        const resp = await fetch('{{ route("kasir.simpan") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({
                items,
                subtotal:     Math.round(subtotal),
                diskon:       Math.round(discount),
                ppn:          Math.round(ppn),
                total_bayar:  Math.round(total),
                metode_bayar: payMethod,
            }),
        });

        const data = await resp.json();

        if (data.success) {
            lastTrxData = {
                no_transaksi: data.no_transaksi,
                kasir:        '{{ Auth::user()->name }}',
                metode:       payMethod,
                subtotal, discount, ppn, total,
                tunai: payMethod === 'tunai' ? tunai : 0,
                kembalian: payMethod === 'tunai' ? tunai - total : 0,
                items: Object.values(cart),
                datetime: new Date(),
            };

            closeModal();

            // Tampilkan success animation
            document.getElementById('success-no').textContent = 'No. ' + data.no_transaksi;
            const sov = document.getElementById('success-overlay');
            sov.classList.add('show');

            // Refresh stok pada kartu produk
            if (data.stok_update) {
                data.stok_update.forEach(u => {
                    const card = document.querySelector(`.product-card[data-id="${u.id}"]`);
                    if (card) {
                        const stockEl = card.querySelector('.product-stock');
                        if (stockEl) stockEl.textContent = 'Stok: ' + u.stok;
                        card.dataset.stok = u.stok; // update for next addToCart
                        if (u.stok <= 0) card.style.opacity = '0.5';
                    }
                });
            }

            const cartSnapshot = { ...cart };
            clearCart();

            // Setelah 1.5 detik, sembunyikan success & buka struk
            setTimeout(() => {
                sov.classList.remove('show');
                buatStruk(lastTrxData);
            }, 1500);

        } else {
            showToast('Gagal: ' + data.message, 'error');
        }
    } catch (err) {
        showToast('Koneksi gagal, coba lagi.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> Konfirmasi Bayar';
    }
}

// ── STRUK ─────────────────────────────────────────────────
function buatStruk(d) {
    // Meta
    const dt = d.datetime;
    const dtStr = dt.toLocaleDateString('id-ID',{day:'2-digit',month:'2-digit',year:'numeric'})
                + ' ' + dt.toLocaleTimeString('id-ID',{hour12:false});
    document.getElementById('s-meta').innerHTML =
        `No: <strong>${d.no_transaksi}</strong><br>Tanggal: ${dtStr}<br>Kasir: ${d.kasir}<br>Metode: ${d.metode.toUpperCase()}`;

    // Items
    let itemsHtml = '';
    d.items.forEach(i => {
        itemsHtml += `<div class="struk-item">
            <span class="struk-item-name">${i.name}</span>
            <span class="struk-item-qty">x${i.qty}</span>
            <span class="struk-item-price">Rp ${fmt(i.price * i.qty)}</span>
        </div>`;
    });
    document.getElementById('s-items').innerHTML = itemsHtml;

    // Summary
    let sumHtml = `<div class="struk-row"><span>Subtotal</span><span>Rp ${fmt(d.subtotal)}</span></div>`;
    if (d.discount > 0) sumHtml += `<div class="struk-row"><span>Diskon</span><span>-Rp ${fmt(d.discount)}</span></div>`;
    if (d.ppn > 0)      sumHtml += `<div class="struk-row"><span>PPN 11%</span><span>Rp ${fmt(d.ppn)}</span></div>`;
    sumHtml += `<div class="struk-row total"><span>TOTAL</span><span>Rp ${fmt(d.total)}</span></div>`;
    if (d.metode === 'tunai') {
        sumHtml += `<div class="struk-row"><span>Tunai</span><span>Rp ${fmt(d.tunai)}</span></div>`;
        sumHtml += `<div class="struk-row kembalian"><span>Kembalian</span><span>Rp ${fmt(d.kembalian)}</span></div>`;
    } else {
        sumHtml += `<div class="struk-row"><span>Metode</span><span>${d.metode.toUpperCase()}</span></div>`;
    }
    document.getElementById('s-summary').innerHTML = sumHtml;

    // Barcode visual (dekoratif)
    const barcodeWidths = [2,1,3,1,2,3,1,2,1,3,2,1,2,3,1,2,1,3,2,1,3,2,1,2,3,1,2,1,3,2];
    document.getElementById('s-barcode').innerHTML =
        barcodeWidths.map(w => `<span style="width:${w}px"></span>`).join('');

    document.getElementById('s-no-footer').textContent = d.no_transaksi;

    // Tampilkan struk modal
    document.getElementById('struk-overlay').classList.add('show');
}

function selectPrinter(el, printer) {
    document.querySelectorAll('.printer-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    selectedPrinter = printer;

    // Ubah ukuran default berdasarkan printer
    if (printer === 'inkjet') selectSizeByVal('a4');
    else if (printer === 'dot') selectSizeByVal('80');
    else selectSizeByVal('58');
}

function selectSize(btn, size) {
    document.querySelectorAll('.size-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    selectedSize = size;
}

function selectSizeByVal(size) {
    document.querySelectorAll('.size-tab').forEach(b => {
        b.classList.toggle('active', b.textContent.toLowerCase().includes(size));
    });
    selectedSize = size;
}

function doPrint() {
    // Salin konten struk ke print-area
    const printArea = document.getElementById('print-area');
    printArea.innerHTML = document.getElementById('struk-inner').innerHTML;
    printArea.style.display = 'block';

    // Set class ukuran pada body
    document.body.className = 'print-' + selectedSize;

    window.print();

    // Bersihkan setelah print
    setTimeout(() => {
        printArea.style.display = 'none';
        printArea.innerHTML = '';
        document.body.className = '';
    }, 500);
}

function closeStruk() {
    document.getElementById('struk-overlay').classList.remove('show');
}

// ── UTILS ─────────────────────────────────────────────────
function fmt(n) { return Math.round(n).toLocaleString('id-ID'); }

function showToast(msg, type = 'success', duration = 3000) {
    const t = document.getElementById('toast');
    t.querySelector('.toast-msg').textContent  = msg;
    t.querySelector('.toast-icon').textContent = type === 'success' ? '✅' : '⚠️';
    t.className = 'toast show' + (type === 'error' ? ' error' : '');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.remove('show'), duration);
}

// ── SPIN ANIMATION ────────────────────────────────────────
const style = document.createElement('style');
style.textContent = `@keyframes spin { to { transform:rotate(360deg); } }`;
document.head.appendChild(style);

// ── CLICK OUTSIDE CLOSE ───────────────────────────────────
document.getElementById('modal-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
document.getElementById('struk-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeStruk();
});
</script>
@endpush
