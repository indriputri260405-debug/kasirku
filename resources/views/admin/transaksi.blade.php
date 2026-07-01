@extends('admin.layout')
@section('title','Riwayat Transaksi')
@section('page-title','Riwayat Transaksi')
@section('page-sub','Lihat dan kelola riwayat penjualan')

@push('styles')
<style>
.struk-print-area {
    font-family:'Courier New',Courier,monospace;
    font-size:9pt; width:280px;
    padding:16px; background:#fff;
}
.struk-print-area .s-center { text-align:center; }
.struk-print-area .s-bold   { font-weight:700; }
.struk-print-area .s-hr     { border:none;border-top:1px dashed #999;margin:8px 0; }
.struk-print-area .s-row    { display:flex;justify-content:space-between;padding:2px 0;font-size:8.5pt; }
.struk-print-area .s-row-total { display:flex;justify-content:space-between;padding:4px 0;font-weight:900;font-size:10pt; }
.struk-print-area .s-item-name { flex:1;padding-right:8px; }
.struk-print-area .s-item-qty  { min-width:30px;text-align:center;color:#555; }
.struk-print-area .s-item-price{ min-width:70px;text-align:right;font-weight:600; }

@media print {
    * { visibility:hidden !important; }
    #struk-print-container, #struk-print-container * { visibility:visible !important; }
    #struk-print-container {
        position:fixed !important; top:0 !important; left:0 !important;
        z-index:9999 !important;
    }
}
</style>
@endpush

@section('content')

{{-- STATS --}}
<div class="stats-grid" style="margin-bottom:20px">
    <div class="stat-card">
        <div class="stat-icon" style="background:#f3e8ff">🛒</div>
        <div>
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value purple">{{ number_format($totalTransaksi) }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe">💰</div>
        <div>
            <div class="stat-label">Total Penjualan</div>
            <div class="stat-value blue">Rp {{ number_format($totalPenjualan,0,',','.') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7">📈</div>
        <div>
            <div class="stat-label">Laba Kotor</div>
            <div class="stat-value {{ $labaKotor >= 0 ? 'green' : 'red' }}">
                Rp {{ number_format(abs($labaKotor),0,',','.') }}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Transaksi</div>
        <div style="display:flex;gap:10px">
            <button class="btn btn-outline btn-sm" onclick="toggleFilter()">
                📅 Filter
            </button>
            <div class="search-wrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" placeholder="Cari no. transaksi..." id="search-trx"
                    value="{{ request('q') }}" style="width:200px"
                    onkeydown="if(event.key==='Enter')doSearch()">
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div id="filter-panel" style="display:none;margin-bottom:16px;padding:14px;background:var(--muted);border-radius:12px">
        <form method="GET" action="{{ route('admin.transaksi') }}"
              style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
            <div>
                <label class="form-label" style="font-size:0.73rem">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ request('dari') }}">
            </div>
            <div>
                <label class="form-label" style="font-size:0.73rem">Sampai</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}">
            </div>
            <div>
                <label class="form-label" style="font-size:0.73rem">Metode</label>
                <select name="metode">
                    <option value="">Semua</option>
                    <option value="tunai" {{ request('metode')=='tunai'?'selected':'' }}>Tunai</option>
                    <option value="qris"  {{ request('metode')=='qris' ?'selected':'' }}>QRIS</option>
                    <option value="debit" {{ request('metode')=='debit'?'selected':'' }}>Debit</option>
                </select>
            </div>
            <div>
                <label class="form-label" style="font-size:0.73rem">Kasir</label>
                <select name="kasir_id">
                    <option value="">Semua Kasir</option>
                    @foreach($daftarKasir as $k)
                    <option value="{{ $k->id }}" {{ request('kasir_id')==$k->id?'selected':'' }}>{{ $k->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
            <a href="{{ route('admin.transaksi') }}" class="btn btn-outline btn-sm">Reset</a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Transaksi</th><th>Tanggal/Jam</th><th>Kasir</th>
                <th>Total Item</th><th>Total Bayar</th><th>Metode</th>
                <th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $t)
            <tr>
                <td><span style="font-weight:700;color:var(--brown)">{{ $t->no_transaksi }}</span></td>
                <td style="font-size:0.78rem">{{ \Carbon\Carbon::parse($t->created_at)->format('d/m/Y H:i') }}</td>
                <td>{{ $t->kasir?->name ?? '-' }}</td>
                <td style="text-align:center">{{ $t->total_item }}</td>
                <td style="font-weight:700">Rp {{ number_format($t->total_bayar,0,',','.') }}</td>
                <td><span class="badge badge-blue">{{ strtoupper($t->metode_bayar) }}</span></td>
                <td><span class="badge badge-green">Lunas</span></td>
                <td>
                    <div style="display:flex;gap:6px">
                        {{-- Lihat Detail --}}
                        <button class="btn btn-outline btn-sm btn-icon" title="Lihat Detail"
                            onclick="lihatDetail({{ $t->id }})">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                        {{-- Reprint Struk --}}
                        <button class="btn btn-primary btn-sm btn-icon" title="Cetak Ulang Struk"
                            onclick="reprintStruk({{ $t->id }})">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 6 2 18 2 18 9"/>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                <rect x="6" y="14" width="12" height="8"/>
                            </svg>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;color:var(--text-muted);padding:40px">
                    <div style="font-size:2rem;margin-bottom:8px">🧾</div>
                    Belum ada transaksi
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:16px">
        {{ $transaksi->appends(request()->query())->links() }}
    </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal-overlay" id="modal-detail">
    <div class="modal-box" style="width:520px">
        <div class="modal-title">Detail Transaksi</div>
        <div id="detail-content">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px">
                <div style="background:var(--muted);border-radius:10px;padding:12px">
                    <div style="font-size:0.7rem;color:var(--text-muted);font-weight:700;margin-bottom:3px">NO. TRANSAKSI</div>
                    <div id="d-no" style="font-weight:800;color:var(--brown)"></div>
                </div>
                <div style="background:var(--muted);border-radius:10px;padding:12px">
                    <div style="font-size:0.7rem;color:var(--text-muted);font-weight:700;margin-bottom:3px">TANGGAL</div>
                    <div id="d-tgl" style="font-weight:600;font-size:0.85rem"></div>
                </div>
                <div style="background:var(--muted);border-radius:10px;padding:12px">
                    <div style="font-size:0.7rem;color:var(--text-muted);font-weight:700;margin-bottom:3px">KASIR</div>
                    <div id="d-kasir" style="font-weight:600;font-size:0.85rem"></div>
                </div>
                <div style="background:var(--muted);border-radius:10px;padding:12px">
                    <div style="font-size:0.7rem;color:var(--text-muted);font-weight:700;margin-bottom:3px">METODE BAYAR</div>
                    <div id="d-metode" style="font-weight:600;font-size:0.85rem"></div>
                </div>
            </div>

            <div style="font-size:0.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px">
                Item Dibeli
            </div>
            <div id="d-items" style="background:var(--muted);border-radius:10px;padding:12px;margin-bottom:12px;max-height:160px;overflow-y:auto"></div>

            <div id="d-summary"></div>
        </div>
        <div class="modal-actions">
            <button class="btn btn-outline" onclick="closeModal('modal-detail')">Tutup</button>
            <button class="btn btn-primary" id="btn-reprint-from-detail" onclick="">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak Struk
            </button>
        </div>
    </div>
</div>

{{-- HIDDEN STRUK PRINT --}}
<div id="struk-print-container" style="display:none">
    <div class="struk-print-area" id="struk-print-content"></div>
</div>

@endsection

@push('scripts')
<script>
function toggleFilter() {
    const p = document.getElementById('filter-panel');
    p.style.display = p.style.display === 'none' ? 'block' : 'none';
}
function doSearch() {
    window.location = '?q=' + document.getElementById('search-trx').value;
}
function closeModal(id) { document.getElementById(id).classList.remove('show'); }

// ── LIHAT DETAIL ──────────────────────────────────────────
async function lihatDetail(id) {
    const data = await fetchTrx(id);
    if (!data) return;

    document.getElementById('d-no').textContent     = data.no_transaksi;
    document.getElementById('d-tgl').textContent    = data.created_at;
    document.getElementById('d-kasir').textContent  = data.kasir;
    document.getElementById('d-metode').textContent = data.metode_bayar.toUpperCase();

    // Items
    let html = '';
    data.details.forEach(d => {
        html += `<div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border);font-size:0.82rem">
            <span style="flex:1;font-weight:600">${d.nama_produk}</span>
            <span style="color:var(--text-muted);margin:0 12px">×${d.qty}</span>
            <span style="font-weight:700">Rp ${fmt(d.subtotal)}</span>
        </div>`;
    });
    document.getElementById('d-items').innerHTML = html || '<div style="color:var(--text-muted);font-size:0.8rem">Tidak ada detail</div>';

    // Summary
    let sum = `<div style="font-size:0.82rem">
        <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--muted)">
            <span style="color:var(--text-muted)">Subtotal</span>
            <span style="font-weight:600">Rp ${fmt(data.subtotal)}</span>
        </div>`;
    if (data.diskon > 0) sum += `<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--muted)">
        <span style="color:var(--text-muted)">Diskon</span>
        <span style="color:var(--green);font-weight:600">−Rp ${fmt(data.diskon)}</span></div>`;
    if (data.ppn > 0) sum += `<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid var(--muted)">
        <span style="color:var(--text-muted)">PPN 11%</span>
        <span style="font-weight:600">Rp ${fmt(data.ppn)}</span></div>`;
    sum += `<div style="display:flex;justify-content:space-between;padding:10px 0;font-weight:800;font-size:1rem;border-top:2px solid var(--border);margin-top:4px">
        <span>Total</span>
        <span style="color:var(--brown)">Rp ${fmt(data.total_bayar)}</span>
    </div></div>`;
    document.getElementById('d-summary').innerHTML = sum;

    // Set reprint button
    document.getElementById('btn-reprint-from-detail').onclick = () => {
        closeModal('modal-detail');
        doReprint(data);
    };

    document.getElementById('modal-detail').classList.add('show');
}

// ── REPRINT STRUK ─────────────────────────────────────────
async function reprintStruk(id) {
    const data = await fetchTrx(id);
    if (!data) return;
    doReprint(data);
}

function doReprint(data) {
    // Bangun HTML struk
    let itemsHtml = '';
    data.details.forEach(d => {
        itemsHtml += `
        <div style="display:flex;justify-content:space-between;padding:2px 0">
            <span style="flex:1">${d.nama_produk}</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:0 0 3px 8px;font-size:8pt">
            <span style="color:#555">${d.qty} × Rp ${fmt(d.harga)}</span>
            <span style="font-weight:700">Rp ${fmt(d.subtotal)}</span>
        </div>`;
    });

    let summaryHtml = `
        <div style="display:flex;justify-content:space-between;padding:2px 0">
            <span>Subtotal</span><span>Rp ${fmt(data.subtotal)}</span>
        </div>`;
    if (data.diskon > 0) summaryHtml += `
        <div style="display:flex;justify-content:space-between;padding:2px 0">
            <span>Diskon</span><span>-Rp ${fmt(data.diskon)}</span>
        </div>`;
    if (data.ppn > 0) summaryHtml += `
        <div style="display:flex;justify-content:space-between;padding:2px 0">
            <span>PPN 11%</span><span>Rp ${fmt(data.ppn)}</span>
        </div>`;
    summaryHtml += `
        <div style="display:flex;justify-content:space-between;padding:5px 0;font-weight:900;font-size:11pt;border-top:1px solid #333;margin-top:4px">
            <span>TOTAL</span><span>Rp ${fmt(data.total_bayar)}</span>
        </div>
        <div style="display:flex;justify-content:space-between;padding:2px 0">
            <span>Metode</span><span>${data.metode_bayar.toUpperCase()}</span>
        </div>`;

    // Barcode dekoratif
    const bw = [2,1,3,1,2,3,1,2,1,3,2,1,2,3,1,2,1,3,2,1,3,2,1];
    const barcode = bw.map(w => `<span style="display:inline-block;width:${w}px;height:28px;background:#222;margin:0 0.5px"></span>`).join('');

    const html = `
    <div style="font-family:'Courier New',monospace;font-size:9pt;width:280px;padding:16px;background:#fff">
        <div style="text-align:center;margin-bottom:10px">
            <div style="font-size:13pt;font-weight:900;letter-spacing:2px">☕ KASIRKU</div>
            <div style="font-size:8pt;color:#555">Cafe Kopitiam Sorjam</div>
            <div style="font-size:7.5pt;color:#777;margin-top:4px">Jl. Kopitiam No. 1, Batam | 0812-3456-7890</div>
        </div>
        <div style="border-top:1px dashed #999;margin:8px 0"></div>
        <div style="font-size:8pt;line-height:1.7">
            <div>No     : <strong>${data.no_transaksi}</strong></div>
            <div>Tanggal: ${data.created_at}</div>
            <div>Kasir  : ${data.kasir}</div>
            <div>Metode : ${data.metode_bayar.toUpperCase()}</div>
        </div>
        <div style="border-top:1px dashed #999;margin:8px 0"></div>
        <div style="font-size:8.5pt">${itemsHtml}</div>
        <div style="border-top:1px dashed #999;margin:8px 0"></div>
        <div style="font-size:8.5pt">${summaryHtml}</div>
        <div style="border-top:1px dashed #999;margin:8px 0"></div>
        <div style="text-align:center;margin:8px 0">${barcode}</div>
        <div style="text-align:center;font-size:7.5pt;color:#888;margin-top:6px;line-height:1.7">
            Terima kasih sudah berkunjung!<br>
            Sampai jumpa lagi ☕<br>
            <strong>${data.no_transaksi}</strong>
        </div>
        <div style="text-align:center;font-size:7pt;color:#bbb;margin-top:10px">* * SALINAN STRUK * *</div>
    </div>`;

    document.getElementById('struk-print-content').innerHTML = html;
    document.getElementById('struk-print-container').style.display = 'block';
    window.print();
    setTimeout(() => {
        document.getElementById('struk-print-container').style.display = 'none';
    }, 1000);
}

// ── FETCH ─────────────────────────────────────────────────
async function fetchTrx(id) {
    try {
        const resp = await fetch(`/admin/transaksi/${id}`, {
            headers: { 'Accept': 'application/json' }
        });
        return await resp.json();
    } catch (e) {
        alert('Gagal mengambil data transaksi.');
        return null;
    }
}

function fmt(n) { return Math.round(n).toLocaleString('id-ID'); }

// Close modal on overlay click
document.getElementById('modal-detail').addEventListener('click', function(e) {
    if (e.target === this) closeModal('modal-detail');
});
</script>
@endpush
