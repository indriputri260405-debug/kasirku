@extends('admin.layout')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-sub','Ringkasan penjualan & performa toko')

@push('styles')
<style>
.stats-grid-6 {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px; margin-bottom:20px;
}
.stat-card-sm {
    background:#fff; border-radius:14px; padding:16px 18px;
    border:1.5px solid var(--border);
    display:flex; align-items:center; gap:14px;
    transition:all 0.2s;
}
.stat-card-sm:hover {
    border-color:var(--brown);
    box-shadow:0 4px 16px rgba(92,26,14,0.08);
    transform:translateY(-2px);
}
.stat-icon-sm {
    width:44px; height:44px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.2rem; flex-shrink:0;
}
.stat-label { font-size:0.72rem; color:var(--text-muted); font-weight:600; margin-bottom:3px; }
.stat-value { font-size:1.2rem; font-weight:800; line-height:1; }
.stat-sub   { font-size:0.68rem; color:var(--text-muted); margin-top:3px; }

.charts-row  { display:grid; grid-template-columns:2fr 1fr; gap:14px; margin-bottom:14px; }
.charts-row2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px; }
.chart-wrap  { position:relative; height:220px; }

.metode-item {
    display:flex; align-items:center; justify-content:space-between;
    padding:10px 0; border-bottom:1px solid var(--muted);
}
.metode-item:last-child { border:none; }
.metode-icon { font-size:1.2rem; margin-right:10px; }
.metode-name { font-size:0.82rem; font-weight:600; }
.metode-count { font-size:0.72rem; color:var(--text-muted); }
.metode-amount { font-size:0.85rem; font-weight:800; color:var(--brown); }

.stok-item {
    display:flex; align-items:center; justify-content:space-between;
    padding:8px 0; border-bottom:1px solid var(--muted); font-size:0.82rem;
}
.stok-item:last-child { border:none; }
.stok-nama  { font-weight:600; flex:1; }
.stok-badge {
    padding:2px 10px; border-radius:20px;
    font-size:0.68rem; font-weight:700;
}

.trx-row { cursor:pointer; }
.trx-row:hover td { background:var(--brown-xlt) !important; }
</style>
@endpush

@section('content')

{{-- ── STATS 6 CARD ── --}}
<div class="stats-grid-6">
    <div class="stat-card-sm">
        <div class="stat-icon-sm" style="background:#f3e8ff">🛒</div>
        <div>
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value purple">{{ number_format($totalTransaksi) }}</div>
            <div class="stat-sub">Hari ini: {{ $trxHariIni }} transaksi</div>
        </div>
    </div>
    <div class="stat-card-sm">
        <div class="stat-icon-sm" style="background:#dbeafe">💰</div>
        <div>
            <div class="stat-label">Total Penjualan</div>
            <div class="stat-value blue">Rp {{ number_format($totalPenjualan,0,',','.') }}</div>
            <div class="stat-sub">Hari ini: Rp {{ number_format($pendapatanHariIni,0,',','.') }}</div>
        </div>
    </div>
    <div class="stat-card-sm">
        <div class="stat-icon-sm" style="background:#dcfce7">📈</div>
        <div>
            <div class="stat-label">Laba Kotor</div>
            <div class="stat-value {{ $labaKotor >= 0 ? 'green' : 'red' }}">
                Rp {{ number_format(abs($labaKotor),0,',','.') }}
            </div>
            <div class="stat-sub">{{ $labaKotor >= 0 ? 'Keuntungan' : 'Merugi' }}</div>
        </div>
    </div>
</div>

{{-- ── CHARTS ROW 1 ── --}}
<div class="charts-row">
    {{-- Grafik 7 hari --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Penjualan 7 Hari Terakhir</div>
                <div class="card-subtitle">Total pendapatan per hari</div>
            </div>
            <span style="font-size:0.78rem;color:var(--text-muted)">
                Total: <strong style="color:var(--brown)">Rp {{ number_format(array_sum($chartData),0,',','.') }}</strong>
            </span>
        </div>
        <div class="chart-wrap">
            <canvas id="chartPenjualan"></canvas>
        </div>
    </div>

    {{-- Metode Bayar --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Metode Pembayaran</div>
        </div>
        @php
            $metodeIcons = ['tunai'=>'💵','qris'=>'📱','debit'=>'💳'];
        @endphp
        @forelse(['tunai','qris','debit'] as $m)
        <div class="metode-item">
            <span class="metode-icon">{{ $metodeIcons[$m] }}</span>
            <div style="flex:1">
                <div class="metode-name">{{ strtoupper($m) }}</div>
                <div class="metode-count">{{ $perMetode[$m]->jumlah ?? 0 }} transaksi</div>
            </div>
            <div class="metode-amount">
                Rp {{ number_format($perMetode[$m]->total ?? 0, 0, ',', '.') }}
            </div>
        </div>
        @empty
        @endforelse
    </div>
</div>

{{-- ── CHARTS ROW 2 ── --}}
<div class="charts-row2">
    {{-- Top Produk --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Produk Terlaris</div>
            <div class="card-subtitle">Berdasarkan total terjual</div>
        </div>
        @forelse($topProducts as $i => $p)
        <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--muted)">
            <div style="width:26px;height:26px;border-radius:50%;background:{{ $i==0?'#5c1a0e':($i==1?'#92400e':'var(--muted)') }};color:{{ $i<2?'#fff':'var(--brown)' }};font-size:0.72rem;font-weight:800;display:flex;align-items:center;justify-content:center;flex-shrink:0">{{ $i+1 }}</div>
            <div style="flex:1;min-width:0">
                <div style="font-size:0.82rem;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->nama }}</div>
                <div style="font-size:0.7rem;color:var(--text-muted)">Rp {{ number_format($p->total_omzet,0,',','.') }}</div>
            </div>
            <div style="text-align:right;flex-shrink:0">
                <div style="font-size:0.85rem;font-weight:800;color:var(--brown)">{{ $p->total_terjual }}</div>
                <div style="font-size:0.68rem;color:var(--text-muted)">terjual</div>
            </div>
        </div>
        @empty
        <div style="text-align:center;color:var(--text-muted);padding:24px;font-size:0.82rem">
            Belum ada data penjualan
        </div>
        @endforelse
    </div>

    {{-- Stok Menipis --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Stok Menipis</div>
                <div class="card-subtitle">Produk dengan stok ≤ 10</div>
            </div>
            @if($stokMenipis > 0)
            <span class="badge badge-red">{{ $stokMenipis }} produk</span>
            @endif
        </div>
        @php $stokRendah = \App\Models\Product::where('stok','<=',10)->orderBy('stok')->take(6)->get(); @endphp
        @forelse($stokRendah as $p)
        <div class="stok-item">
            <span class="stok-nama">{{ $p->nama }}</span>
            <span class="stok-badge {{ $p->stok==0?'badge-red':($p->stok<=5?'badge-red':'badge-orange') }}">
                Stok: {{ $p->stok }}
            </span>
        </div>
        @empty
        <div style="text-align:center;color:var(--green);padding:24px;font-size:0.82rem">
            ✅ Semua stok aman
        </div>
        @endforelse
    </div>
</div>

{{-- ── TRANSAKSI TERBARU ── --}}
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Transaksi Terbaru</div>
            <div class="card-subtitle">6 transaksi terakhir</div>
        </div>
        <a href="{{ route('admin.transaksi') }}" class="btn btn-outline btn-sm">Lihat semua →</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>No. Transaksi</th><th>Tanggal/Jam</th><th>Kasir</th>
                <th>Total Item</th><th>Total Bayar</th><th>Metode</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentTransaksi as $t)
            <tr class="trx-row" onclick="window.location='{{ route('admin.transaksi') }}'">
                <td><span style="font-weight:700;color:var(--brown)">{{ $t->no_transaksi }}</span></td>
                <td style="font-size:0.78rem">{{ \Carbon\Carbon::parse($t->created_at)->format('d/m/Y H:i') }}</td>
                <td>{{ $t->kasir?->name ?? '-' }}</td>
                <td style="text-align:center">{{ $t->total_item }}</td>
                <td style="font-weight:700">Rp {{ number_format($t->total_bayar,0,',','.') }}</td>
                <td><span class="badge badge-blue">{{ strtoupper($t->metode_bayar) }}</span></td>
                <td><span class="badge badge-green">Lunas</span></td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px">
                Belum ada transaksi. Mulai jual produk dari halaman Kasir!
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartPenjualan').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Penjualan',
            data: {!! json_encode($chartData) !!},
            backgroundColor: (ctx) => {
                const max = Math.max(...{!! json_encode($chartData) !!});
                return ctx.parsed.y === max
                    ? 'rgba(92,26,14,0.9)'
                    : 'rgba(92,26,14,0.2)';
            },
            borderColor: '#5c1a0e',
            borderWidth: 1.5,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(0,0,0,0.04)' },
                ticks: {
                    font: { family: 'Plus Jakarta Sans', size: 10 },
                    callback: v => v === 0 ? '0' : 'Rp ' + (v/1000) + 'k'
                }
            },
            x: {
                grid: { display: false },
                ticks: { font: { family: 'Plus Jakarta Sans', size: 10 } }
            }
        }
    }
});
</script>
@endpush
