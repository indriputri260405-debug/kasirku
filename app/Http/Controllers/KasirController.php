<?php
// FILE: app/Http/Controllers/KasirController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;

class KasirController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'kasir') {
            return redirect()->route('admin.dashboard');
        }
        $products = Product::orderBy('kategori')->orderBy('nama')->get();
        return view('kasir.index', compact('products'));
    }

    public function simpanTransaksi(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:products,id',
            'items.*.qty'    => 'required|integer|min:1',
            'subtotal'       => 'required|numeric|min:0',
            'diskon'         => 'numeric|min:0',
            'ppn'            => 'numeric|min:0',
            'total_bayar'    => 'required|numeric|min:0',
            'metode_bayar'   => 'required|in:tunai,qris,debit',
        ]);

        DB::beginTransaction();
        try {
            // Generate nomor transaksi
            $count  = Transaksi::whereYear('created_at', now()->year)->count() + 1;
            $noTrx  = 'TRX-' . now()->year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            $totalItem = array_sum(array_column($request->items, 'qty'));

            $transaksi = Transaksi::create([
                'no_transaksi' => $noTrx,
                'kasir_id'     => Auth::id(),
                'total_item'   => $totalItem,
                'subtotal'     => $request->subtotal,
                'diskon'       => $request->diskon ?? 0,
                'ppn'          => $request->ppn ?? 0,
                'total_bayar'  => $request->total_bayar,
                'metode_bayar' => $request->metode_bayar,
            ]);

            $stokUpdate = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);

                if ($product->stok < $item['qty']) {
                    throw new \Exception("Stok {$product->nama} tidak mencukupi! (tersisa {$product->stok})");
                }

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'product_id'   => $product->id,
                    'nama_produk'  => $product->nama,
                    'harga'        => $product->harga,
                    'qty'          => $item['qty'],
                    'subtotal'     => $product->harga * $item['qty'],
                ]);

                $product->decrement('stok', $item['qty']);

                // Kirim info stok terbaru ke frontend
                $stokUpdate[] = [
                    'id'   => $product->id,
                    'stok' => $product->fresh()->stok,
                ];
            }

            DB::commit();

            return response()->json([
                'success'      => true,
                'no_transaksi' => $noTrx,
                'stok_update'  => $stokUpdate,
                'message'      => 'Transaksi berhasil!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
