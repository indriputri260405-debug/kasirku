@extends('admin.layout')
@section('title','Pengeluaran')
@section('page-title','Pengeluaran')
@section('page-sub','Catat dan kelola pengeluaran operasional')

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:16px">

    {{-- Tabel --}}
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Daftar Pengeluaran</div>
                <div class="card-subtitle">{{ $pengeluarans->total() }} data</div>
            </div>
            <button class="btn btn-primary" onclick="openModal()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah
            </button>
        </div>

        <table>
            <thead>
                <tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Jumlah</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pengeluarans as $p)
                <tr>
                    <td style="font-size:0.8rem">{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                    <td style="font-weight:600">{{ $p->keterangan }}</td>
                    <td><span class="badge badge-orange">{{ ucfirst($p->kategori) }}</span></td>
                    <td style="font-weight:700;color:var(--red)">Rp {{ number_format($p->jumlah,0,',','.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.pengeluaran.delete', $p->id) }}"
                              onsubmit="return confirm('Hapus pengeluaran ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px">Belum ada pengeluaran</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:14px;font-size:0.78rem;color:var(--text-muted)">
            Menampilkan {{ $pengeluarans->firstItem() ?? 0 }}–{{ $pengeluarans->lastItem() ?? 0 }} dari {{ $pengeluarans->total() }} data
        </div>
    </div>

    {{-- Summary --}}
    <div style="display:flex;flex-direction:column;gap:14px">
        <div class="card">
            <div class="card-title" style="margin-bottom:14px">Total Pengeluaran</div>
            <div style="font-size:1.6rem;font-weight:800;color:var(--red)">
                Rp {{ number_format($totalPengeluaran,0,',','.') }}
            </div>
            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:4px">Bulan ini</div>
        </div>

        <div class="card">
            <div class="card-title" style="margin-bottom:14px">Per Kategori</div>
            @foreach($perKategori as $k)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--muted);font-size:0.83rem">
                <span style="font-weight:600">{{ ucfirst($k->kategori) }}</span>
                <span style="font-weight:700;color:var(--red)">Rp {{ number_format($k->total,0,',','.') }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- MODAL --}}
<div class="modal-overlay" id="modal-pengeluaran">
    <div class="modal-box">
        <div class="modal-title">Tambah Pengeluaran</div>
        <form method="POST" action="{{ route('admin.pengeluaran.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Beli bahan baku, bayar listrik, dll" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="operasional">Operasional</option>
                        <option value="bahan_baku">Bahan Baku</option>
                        <option value="gaji">Gaji</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah (Rp)</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="50000" required min="0">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal()  { document.getElementById('modal-pengeluaran').classList.add('show'); }
function closeModal() { document.getElementById('modal-pengeluaran').classList.remove('show'); }
document.getElementById('modal-pengeluaran').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endpush
