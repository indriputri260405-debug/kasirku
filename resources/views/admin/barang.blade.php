@extends('admin.layout')
@section('title','Barang & Stok')
@section('page-title','Barang & Stok')
@section('page-sub','Kelola produk dan stok')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Produk</div>
            <div class="card-subtitle">{{ $products->total() }} produk terdaftar</div>
        </div>
        <div style="display:flex;gap:10px;align-items:center">
            <div class="search-wrap">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Cari produk..." id="search-input" value="{{ request('q') }}" style="width:200px" onkeydown="if(event.key==='Enter')doSearch()">
            </div>
            <select onchange="doFilter(this.value)" style="width:130px">
                <option value="">Semua kategori</option>
                <option value="makanan"  {{ request('kategori')=='makanan'  ? 'selected':'' }}>Makanan</option>
                <option value="minuman"  {{ request('kategori')=='minuman'  ? 'selected':'' }}>Minuman</option>
                <option value="lainnya"  {{ request('kategori')=='lainnya'  ? 'selected':'' }}>Lainnya</option>
            </select>
            <button class="btn btn-primary" onclick="openModal()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Tambah Produk
            </button>
        </div>
    </div>

    <table>
        <thead>
            <tr><th>Gambar</th><th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse($products as $p)
            <tr>
                <td>
                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" style="width:44px;height:44px;object-fit:cover;border-radius:8px;border:1.5px solid var(--border)">
                    @else
                        <div style="width:44px;height:44px;border-radius:8px;background:var(--muted);display:flex;align-items:center;justify-content:center;font-size:1.2rem">☕</div>
                    @endif
                </td>
                <td style="font-weight:700;color:var(--text-muted);font-size:0.78rem">{{ $p->kode }}</td>
                <td style="font-weight:600">{{ $p->nama }}</td>
                <td>
                    <span class="badge {{ $p->kategori=='makanan'?'badge-orange':($p->kategori=='minuman'?'badge-blue':'badge-brown') }}">
                        {{ ucfirst($p->kategori) }}
                    </span>
                </td>
                <td style="font-weight:700">Rp {{ number_format($p->harga,0,',','.') }}</td>
                <td>
                    <span class="{{ $p->stok<=5 ? 'badge badge-red' : ($p->stok<=20 ? 'badge badge-orange':'') }}"
                          style="{{ $p->stok>20 ? 'font-weight:600':'' }}">
                        {{ $p->stok }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:6px">
                        <button class="btn btn-outline btn-sm btn-icon" title="Edit"
                            onclick="openEdit({{ $p->id }},'{{ addslashes($p->nama) }}','{{ $p->kode }}','{{ $p->kategori }}',{{ $p->harga }},{{ $p->stok }})">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        </button>
                        <form method="POST" action="{{ route('admin.barang.delete',$p->id) }}" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-icon">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M9 6V4h6v2"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px">Belum ada produk</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:16px;display:flex;align-items:center;justify-content:space-between">
        <div style="font-size:0.78rem;color:var(--text-muted)">
            Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} data
        </div>
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>

{{-- MODAL TAMBAH / EDIT --}}
<div class="modal-overlay" id="modal-barang">
    <div class="modal-box">
        <div class="modal-title" id="modal-title">Tambah Produk</div>
        <form method="POST" id="form-barang" action="{{ route('admin.barang.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="kode" id="f-kode" class="form-control" placeholder="BRG-001" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" id="f-kategori" class="form-control">
                        <option value="makanan">Makanan</option>
                        <option value="minuman">Minuman</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama" id="f-nama" class="form-control" placeholder="Nama produk" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" id="f-harga" class="form-control" placeholder="25000" required min="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" id="f-stok" class="form-control" placeholder="0" required min="0">
                </div>
            </div>

            {{-- Upload Gambar --}}
            <div class="form-group">
                <label class="form-label">Gambar Produk <span style="color:var(--text-muted);font-weight:400">(opsional, max 2MB)</span></label>
                <div id="upload-area" onclick="document.getElementById('f-gambar').click()"
                    style="border:2px dashed var(--border);border-radius:12px;padding:20px;text-align:center;cursor:pointer;transition:border-color 0.2s"
                    onmouseover="this.style.borderColor='var(--brown)'" onmouseout="this.style.borderColor='var(--border)'">
                    <div id="upload-preview" style="display:none;margin-bottom:8px">
                        <img id="preview-img" style="max-height:80px;border-radius:8px;object-fit:cover">
                    </div>
                    <div id="upload-placeholder">
                        <div style="font-size:1.8rem;margin-bottom:4px">🖼️</div>
                        <div style="font-size:0.8rem;color:var(--text-muted)">Klik untuk pilih gambar</div>
                        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:2px">JPG, PNG, WEBP</div>
                    </div>
                </div>
                <input type="file" name="gambar" id="f-gambar" accept="image/*" style="display:none" onchange="previewGambar(this)">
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
function openModal() {
    document.getElementById('modal-title').textContent = 'Tambah Produk';
    document.getElementById('form-barang').action = '{{ route("admin.barang.store") }}';
    document.getElementById('form-method').value = 'POST';
    ['kode','nama','harga','stok'].forEach(f => document.getElementById('f-'+f).value = '');
    document.getElementById('f-kategori').value = 'makanan';
    document.getElementById('f-gambar').value = '';
    document.getElementById('upload-preview').style.display = 'none';
    document.getElementById('upload-placeholder').style.display = 'block';
    document.getElementById('modal-barang').classList.add('show');
}
function openEdit(id, nama, kode, kat, harga, stok) {
    document.getElementById('modal-title').textContent = 'Edit Produk';
    document.getElementById('form-barang').action = `/admin/barang/${id}`;
    document.getElementById('form-method').value = 'PUT';
    document.getElementById('f-kode').value = kode;
    document.getElementById('f-nama').value = nama;
    document.getElementById('f-kategori').value = kat;
    document.getElementById('f-harga').value = harga;
    document.getElementById('f-stok').value = stok;
    document.getElementById('f-gambar').value = '';
    document.getElementById('upload-preview').style.display = 'none';
    document.getElementById('upload-placeholder').style.display = 'block';
    document.getElementById('modal-barang').classList.add('show');
}
function closeModal() { document.getElementById('modal-barang').classList.remove('show'); }
function previewGambar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('upload-preview').style.display = 'block';
            document.getElementById('upload-placeholder').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function doSearch() { window.location = `?q=${document.getElementById('search-input').value}&kategori={{ request('kategori') }}`; }
function doFilter(kat) { window.location = `?kategori=${kat}&q={{ request('q') }}`; }
document.getElementById('modal-barang').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endpush
