<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;
use App\Models\Transaksi;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── USERS ──────────────────────────────────────────
        $admin = User::updateOrCreate(['username'=>'admin'], [
            'name'     => 'Indri Putri Anggraini',
            'username' => 'admin',
            'email'    => 'admin@kasirku.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
        $kasir = User::updateOrCreate(['username'=>'kasir'], [
            'name'     => 'Fadillah Rezki',
            'username' => 'kasir',
            'email'    => 'kasir@kasirku.com',
            'password' => Hash::make('kasir123'),
            'role'     => 'kasir',
        ]);
        $this->command->info('✅ Users seeded');

        // ── PRODUCTS ───────────────────────────────────────
        $products = [
            ['kode'=>'BRG-OS1','nama'=>'Croissant',                 'kategori'=>'makanan','harga'=>29000,'stok'=>120],
            ['kode'=>'BRG-OS2','nama'=>'Chocolate Chip Cookie',     'kategori'=>'makanan','harga'=>18000,'stok'=>33],
            ['kode'=>'BRG-OS3','nama'=>'Roti Bakar Susu',           'kategori'=>'makanan','harga'=>22000,'stok'=>50],
            ['kode'=>'BRG-OS4','nama'=>'Sandwich Tuna',             'kategori'=>'makanan','harga'=>35000,'stok'=>20],
            ['kode'=>'BRG-0B3','nama'=>'Iced Dark Chocolate Milk',  'kategori'=>'minuman','harga'=>34000,'stok'=>32],
            ['kode'=>'BRG-0A1','nama'=>'Kalaras Coffee Lotus Shake','kategori'=>'minuman','harga'=>38000,'stok'=>3],
            ['kode'=>'BRG-001','nama'=>'Cappucino Espresso Latte',  'kategori'=>'minuman','harga'=>17000,'stok'=>120],
            ['kode'=>'BRG-002','nama'=>'Hot Chocolate',             'kategori'=>'minuman','harga'=>37000,'stok'=>81],
            ['kode'=>'BRG-003','nama'=>'Chocolate Milkshake',       'kategori'=>'minuman','harga'=>35000,'stok'=>32],
            ['kode'=>'BRG-004','nama'=>'Es Kopi Susu',              'kategori'=>'minuman','harga'=>25000,'stok'=>60],
            ['kode'=>'BRG-L01','nama'=>'Mineral Water 600ml',       'kategori'=>'lainnya','harga'=>8000, 'stok'=>200],
            ['kode'=>'BRG-L02','nama'=>'Teh Tarik',                 'kategori'=>'lainnya','harga'=>15000,'stok'=>45],
        ];
        foreach ($products as $p) {
            Product::updateOrCreate(['kode'=>$p['kode']], $p);
        }
        $this->command->info('✅ Products seeded: '.count($products).' produk');

        // ── TRANSAKSI SAMPLE ───────────────────────────────
        $metodes = ['tunai','qris','debit'];
        for ($i = 1; $i <= 10; $i++) {
            $total = rand(30000, 150000);
            Transaksi::updateOrCreate(
                ['no_transaksi' => 'TRX-2025-'.str_pad($i,3,'0',STR_PAD_LEFT)],
                [
                    'kasir_id'    => $kasir->id,
                    'total_item'  => rand(1,5),
                    'subtotal'    => $total,
                    'diskon'      => 0,
                    'ppn'         => 0,
                    'total_bayar' => $total,
                    'metode_bayar'=> $metodes[array_rand($metodes)],
                    'created_at'  => Carbon::now()->subDays(rand(0,6))->subHours(rand(0,8)),
                ]
            );
        }
        $this->command->info('✅ Transaksi seeded: 10 transaksi');

        // ── PENGELUARAN SAMPLE ─────────────────────────────
        $pengeluarans = [
            ['tanggal'=>now()->subDays(1),'keterangan'=>'Beli bahan kopi','kategori'=>'bahan_baku','jumlah'=>250000],
            ['tanggal'=>now()->subDays(3),'keterangan'=>'Bayar listrik',  'kategori'=>'operasional','jumlah'=>450000],
            ['tanggal'=>now()->subDays(5),'keterangan'=>'Beli gula pasir','kategori'=>'bahan_baku','jumlah'=>120000],
            ['tanggal'=>now()->subDays(7),'keterangan'=>'Gaji karyawan',  'kategori'=>'gaji',       'jumlah'=>2000000],
        ];
        foreach ($pengeluarans as $p) {
            Pengeluaran::create($p);
        }
        $this->command->info('✅ Pengeluaran seeded');
        $this->command->info('');
        $this->command->info('   Admin  → username: admin | password: admin123');
        $this->command->info('   Kasir  → username: kasir | password: kasir123');
    }
}
