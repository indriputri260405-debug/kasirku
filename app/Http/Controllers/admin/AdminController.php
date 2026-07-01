<?php
// FILE: app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class AdminController extends Controller
{
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Halaman ini hanya untuk Administrator.');
        }
    }

    // ══════════════════════════════════════════════════════
    // DASHBOARD — DATA REAL DARI TRANSAKSI
    // ══════════════════════════════════════════════════════
    public function dashboard()
    {
        $this->checkAdmin();

        // ── Statistik hari ini ──
        $hariIni         = Carbon::today();
        $trxHariIni      = Transaksi::whereDate('created_at', $hariIni)->count();
        $pendapatanHariIni = Transaksi::whereDate('created_at', $hariIni)->sum('total_bayar');

        // ── Statistik keseluruhan ──
        $totalTransaksi  = Transaksi::count();
        $totalPenjualan  = Transaksi::sum('total_bayar');
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $labaKotor       = $totalPenjualan - $totalPengeluaran;

        // ── Stok menipis ──
        $stokMenipis     = Product::where('stok', '<=', 10)->count();

        // ── Chart 7 hari terakhir — data REAL ──
        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date          = Carbon::now()->subDays($i);
            $chartLabels[] = $date->translatedFormat('D, d M');
            $chartData[]   = (int) Transaksi::whereDate('created_at', $date)->sum('total_bayar');
        }

        // ── Top produk dari transaksi REAL ──
        $topProducts = TransaksiDetail::selectRaw('
                product_id,
                nama_produk as nama,
                SUM(qty) as total_terjual,
                SUM(subtotal) as total_omzet
            ')
            ->groupBy('product_id', 'nama_produk')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // ── Transaksi terbaru REAL ──
        $recentTransaksi = Transaksi::with('kasir')
            ->latest()
            ->take(6)
            ->get();

        // ── Transaksi per metode bayar ──
        $perMetode = Transaksi::selectRaw('metode_bayar, COUNT(*) as jumlah, SUM(total_bayar) as total')
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        return view('admin.dashboard', compact(
            'totalTransaksi', 'totalPenjualan', 'labaKotor',
            'trxHariIni', 'pendapatanHariIni', 'stokMenipis',
            'chartLabels', 'chartData',
            'topProducts', 'recentTransaksi', 'perMetode'
        ));
    }

    // ══════════════════════════════════════════════════════
    // BARANG & STOK
    // ══════════════════════════════════════════════════════
    public function barang(Request $request)
    {
        $this->checkAdmin();
        $query = Product::query();
        if ($request->q)        $query->where('nama', 'like', "%{$request->q}%");
        if ($request->kategori) $query->where('kategori', $request->kategori);
        $products = $query->orderBy('nama')->paginate(10);
        return view('admin.barang', compact('products'));
    }

    public function barangStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'kode'     => 'required|string|unique:products,kode',
            'nama'     => 'required|string',
            'kategori' => 'required|in:makanan,minuman,lainnya',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|integer|min:0',
            'gambar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data = $request->only('kode', 'nama', 'kategori', 'harga', 'stok');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }
        Product::create($data);
        return redirect()->route('admin.barang')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function barangUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $product = Product::findOrFail($id);
        $request->validate([
            'kode'     => "required|string|unique:products,kode,{$id}",
            'nama'     => 'required|string',
            'kategori' => 'required|in:makanan,minuman,lainnya',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|integer|min:0',
            'gambar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $data = $request->only('kode', 'nama', 'kategori', 'harga', 'stok');
        if ($request->hasFile('gambar')) {
            if ($product->gambar) Storage::disk('public')->delete($product->gambar);
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('admin.barang')->with('success', 'Produk berhasil diperbarui!');
    }

    public function barangDelete($id)
    {
        $this->checkAdmin();
        $product = Product::findOrFail($id);
        if ($product->gambar) Storage::disk('public')->delete($product->gambar);
        $product->delete();
        return redirect()->route('admin.barang')->with('success', 'Produk berhasil dihapus!');
    }

    // ══════════════════════════════════════════════════════
    // RIWAYAT TRANSAKSI — DATA REAL + REPRINT
    // ══════════════════════════════════════════════════════
    public function transaksi(Request $request)
    {
        $this->checkAdmin();

        $query = Transaksi::with(['kasir', 'details.product']);

        if ($request->q)      $query->where('no_transaksi', 'like', "%{$request->q}%");
        if ($request->dari)   $query->whereDate('created_at', '>=', $request->dari);
        if ($request->sampai) $query->whereDate('created_at', '<=', $request->sampai);
        if ($request->metode) $query->where('metode_bayar', $request->metode);
        if ($request->kasir_id) $query->where('kasir_id', $request->kasir_id);

        $transaksi      = $query->latest()->paginate(10);
        $totalTransaksi = Transaksi::count();
        $totalPenjualan = Transaksi::sum('total_bayar');
        $labaKotor      = $totalPenjualan - Pengeluaran::sum('jumlah');
        $daftarKasir    = User::where('role', 'kasir')->get();

        return view('admin.transaksi', compact(
            'transaksi', 'totalTransaksi', 'totalPenjualan', 'labaKotor', 'daftarKasir'
        ));
    }

    // Detail transaksi untuk modal & reprint (AJAX)
    public function transaksiDetail($id)
    {
        $this->checkAdmin();
        $t = Transaksi::with(['kasir', 'details.product'])->findOrFail($id);
        return response()->json([
            'id'           => $t->id,
            'no_transaksi' => $t->no_transaksi,
            'kasir'        => $t->kasir?->name ?? '-',
            'metode_bayar' => $t->metode_bayar,
            'subtotal'     => $t->subtotal,
            'diskon'       => $t->diskon,
            'ppn'          => $t->ppn,
            'total_bayar'  => $t->total_bayar,
            'total_item'   => $t->total_item,
            'created_at'   => $t->created_at->format('d/m/Y H:i'),
            'details'      => $t->details->map(fn($d) => [
                'nama_produk' => $d->nama_produk,
                'harga'       => $d->harga,
                'qty'         => $d->qty,
                'subtotal'    => $d->subtotal,
            ]),
        ]);
    }

    // ══════════════════════════════════════════════════════
    // LAPORAN — DATA REAL
    // ══════════════════════════════════════════════════════
    public function laporan(Request $request)
    {
        $this->checkAdmin();
        $periode = $request->get('periode', 'minggu');

        $query = Transaksi::query();
        match ($periode) {
            'bulan' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            'tahun' => $query->whereYear('created_at', now()->year),
            default => $query->whereBetween('created_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()]),
        };

        $totalPendapatan  = (clone $query)->sum('total_bayar');
        $totalItemTerjual = (clone $query)->sum('total_item');
        $count            = (clone $query)->count();
        $rataTransaksi    = $count > 0 ? $totalPendapatan / $count : 0;

        // Chart
        $chartLabels = [];
        $chartData   = [];
        if ($periode === 'tahun') {
            for ($i = 1; $i <= 12; $i++) {
                $chartLabels[] = Carbon::create(null, $i)->translatedFormat('M');
                $chartData[]   = (int) Transaksi::whereYear('created_at', now()->year)
                                    ->whereMonth('created_at', $i)->sum('total_bayar');
            }
        } else {
            $days = $periode === 'bulan' ? 30 : 7;
            for ($i = $days - 1; $i >= 0; $i--) {
                $date          = Carbon::now()->subDays($i);
                $chartLabels[] = $date->format('d/m');
                $chartData[]   = (int) Transaksi::whereDate('created_at', $date)->sum('total_bayar');
            }
        }

        // Kategori dari detail transaksi REAL
        $kategoriRaw = TransaksiDetail::join('products', 'products.id', '=', 'transaksi_details.product_id')
            ->selectRaw('products.kategori, SUM(transaksi_details.qty) as total')
            ->groupBy('products.kategori')
            ->pluck('total', 'kategori');

        $kategoriLabels = ['Makanan', 'Minuman', 'Lainnya'];
        $kategoriData   = [
            (int)($kategoriRaw['makanan'] ?? 0),
            (int)($kategoriRaw['minuman'] ?? 0),
            (int)($kategoriRaw['lainnya'] ?? 0),
        ];

        // Top produk REAL
        $topProducts = TransaksiDetail::selectRaw('
                product_id,
                nama_produk as nama,
                SUM(qty) as total_terjual,
                SUM(subtotal) as total_omzet,
                MAX(harga) as harga
            ')
            ->groupBy('product_id', 'nama_produk')
            ->orderByDesc('total_terjual')
            ->take(8)
            ->get()
            ->each(function ($p) {
                $prod = Product::find($p->product_id);
                $p->kategori = $prod?->kategori ?? 'lainnya';
            });

        return view('admin.laporan', compact(
            'totalPendapatan', 'totalItemTerjual', 'rataTransaksi',
            'chartLabels', 'chartData',
            'kategoriLabels', 'kategoriData', 'topProducts'
        ));
    }

    // ══════════════════════════════════════════════════════
    // PENGELUARAN
    // ══════════════════════════════════════════════════════
    public function pengeluaran()
    {
        $this->checkAdmin();
        $pengeluarans     = Pengeluaran::latest()->paginate(10);
        $totalPengeluaran = Pengeluaran::whereMonth('tanggal', now()->month)->sum('jumlah');
        $perKategori      = Pengeluaran::selectRaw('kategori, SUM(jumlah) as total')
            ->whereMonth('tanggal', now()->month)
            ->groupBy('kategori')->get();
        return view('admin.pengeluaran', compact('pengeluarans', 'totalPengeluaran', 'perKategori'));
    }

    public function pengeluaranStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'tanggal'    => 'required|date',
            'keterangan' => 'required|string',
            'kategori'   => 'required|string',
            'jumlah'     => 'required|numeric|min:0',
        ]);
        Pengeluaran::create($request->only('tanggal', 'keterangan', 'kategori', 'jumlah'));
        return redirect()->route('admin.pengeluaran')->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function pengeluaranDelete($id)
    {
        $this->checkAdmin();
        Pengeluaran::findOrFail($id)->delete();
        return redirect()->route('admin.pengeluaran')->with('success', 'Pengeluaran berhasil dihapus!');
    }

    // ══════════════════════════════════════════════════════
    // PENGATURAN
    // ══════════════════════════════════════════════════════
    public function pengaturan()
    {
        $this->checkAdmin();
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('admin.pengaturan', compact('users'));
    }

    public function pengaturanStore(Request $request)
    {
        $this->checkAdmin();
        $request->validate([
            'name'     => 'required|string',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:4',
            'role'     => 'required|in:admin,kasir',
        ]);
        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email ?: null,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);
        return redirect()->route('admin.pengaturan')->with('success', 'User berhasil ditambahkan!');
    }

    public function pengaturanUpdate(Request $request, $id)
    {
        $this->checkAdmin();
        $user = User::findOrFail($id);
        $request->validate([
            'name'     => 'required|string',
            'username' => "required|string|unique:users,username,{$id}",
            'role'     => 'required|in:admin,kasir',
        ]);
        $data = $request->only('name', 'username', 'role', 'email');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('admin.pengaturan')->with('success', 'User berhasil diperbarui!');
    }

    public function pengaturanDelete($id)
    {
        $this->checkAdmin();
        if ((int)$id === Auth::id()) {
            return redirect()->route('admin.pengaturan')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }
        User::findOrFail($id)->delete();
        return redirect()->route('admin.pengaturan')->with('success', 'User berhasil dihapus!');
    }
}
