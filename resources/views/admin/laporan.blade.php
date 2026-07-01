@extends('admin.layout')
@section('title','Laporan')
@section('page-title','Laporan')
@section('page-sub','Analisis penjualan dan performa toko')

@push('styles')
<style>
.laporan-grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px; }
.chart-wrap { height:220px; position:relative; }
.period-tabs { display:flex; gap:8px; margin-bottom:20px; }
.period-btn {
    padding:7px 18px; border-radius:20px; border:1.5px solid var(--border);
    background:#fff; color:var(--text-muted); font-size:0.8rem; font-weight:600;
    cursor:pointer; font-family:'Plus Jakarta Sans',sans-serif; transition:all 0.2s;
}
.period-btn.active { background:var(--brown); color:#fff; border-color:var(--brown); }
</style>
@endpush

@section('content')

<div class="period-tabs">
    <button class="period-btn {{ request('periode','minggu')=='minggu' ? 'active':'' }}" onclick="setPeriode('minggu')">Minggu Ini</button>
    <button class="period-btn {{ request('periode')=='bulan'  ? 'active':'' }}" onclick="setPeriode('bulan')">Bulan Ini</button>
    <button class="period-btn {{ request('periode')=='tahun'  ? 'active':'' }}" onclick="setPeriode('tahun')">Tahun Ini</button>
</div>

{{-- STATS --}}
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe">💰</div>
        <div>
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value blue">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7">📦</div>
        <div>
            <div class="stat-label">Item Terjual</div>
            <div class="stat-value green">{{ number_format($totalItemTerjual,0,',','.') }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#ffedd5">🧾</div>
        <div>
            <div class="stat-label">Rata-rata Transaksi</div>
            <div class="stat-value orange">Rp {{ number_format($rataTransaksi,0,',','.') }}</div>
        </div>
    </div>
</div>

<div class="laporan-grid">
    {{-- Grafik tren --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Tren Penjualan</div>
        </div>
        <div class="chart-wrap">
            <canvas id="chartTren"></canvas>
        </div>
    </div>

    {{-- Penjualan per kategori --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Penjualan per Kategori</div>
        </div>
        <div class="chart-wrap">
            <canvas id="chartKategori"></canvas>
        </div>
    </div>
</div>

{{-- Tabel top produk --}}
<div class="card" style="margin-top:16px">
    <div class="card-header">
        <div class="card-title">Produk Terlaris</div>
        <div style="font-size:0.78rem;color:var(--text-muted)">{{ ucfirst(request('periode','minggu')) }} ini</div>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Nama Produk</th><th>Kategori</th><th>Terjual</th><th>Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse($topProducts as $i => $p)
            <tr>
                <td style="font-weight:800;color:var(--brown)">{{ $i+1 }}</td>
                <td style="font-weight:600">{{ $p->nama }}</td>
                <td><span class="badge {{ $p->kategori=='makanan'?'badge-orange':($p->kategori=='minuman'?'badge-blue':'badge-brown') }}">{{ ucfirst($p->kategori) }}</span></td>
                <td style="font-weight:700">{{ $p->total_terjual }}</td>
                <td style="font-weight:700;color:var(--green)">Rp {{ number_format($p->total_terjual * $p->harga,0,',','.') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:24px">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
function setPeriode(p) { window.location = '?periode='+p; }

// Tren
new Chart(document.getElementById('chartTren').getContext('2d'), {
    type: 'line',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label:'Penjualan',
            data: {!! json_encode($chartData) !!},
            borderColor:'#5c1a0e', backgroundColor:'rgba(92,26,14,0.08)',
            borderWidth:2.5, tension:0.4, fill:true,
            pointBackgroundColor:'#5c1a0e', pointRadius:4,
        }]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{legend:{display:false}},
        scales:{
            y:{beginAtZero:true,grid:{color:'rgba(0,0,0,0.05)'},ticks:{font:{family:'Plus Jakarta Sans',size:11},callback:v=>'Rp '+(v/1000)+'k'}},
            x:{grid:{display:false},ticks:{font:{family:'Plus Jakarta Sans',size:11}}}
        }
    }
});

// Kategori doughnut
new Chart(document.getElementById('chartKategori').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($kategoriLabels) !!},
        datasets:[{
            data: {!! json_encode($kategoriData) !!},
            backgroundColor:['#92400e','#1e40af','#065f46'],
            borderWidth:0, hoverOffset:8,
        }]
    },
    options:{
        responsive:true, maintainAspectRatio:false,
        plugins:{
            legend:{position:'bottom',labels:{font:{family:'Plus Jakarta Sans',size:11},padding:14}}
        },
        cutout:'65%'
    }
});
</script>
@endpush
