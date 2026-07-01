<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Makanan
            ['kode'=>'BRG-OS1', 'nama'=>'Croissant',             'kategori'=>'makanan', 'harga'=>29000, 'stok'=>120],
            ['kode'=>'BRG-OS2', 'nama'=>'Chocolate Chip Cookie', 'kategori'=>'makanan', 'harga'=>18000, 'stok'=>33],
            ['kode'=>'BRG-OS3', 'nama'=>'Roti Bakar Susu',       'kategori'=>'makanan', 'harga'=>22000, 'stok'=>50],
            ['kode'=>'BRG-OS4', 'nama'=>'Sandwich Tuna',         'kategori'=>'makanan', 'harga'=>35000, 'stok'=>20],

            // Minuman
            ['kode'=>'BRG-0B3', 'nama'=>'Iced Dark Chocolate Milk',  'kategori'=>'minuman', 'harga'=>34000, 'stok'=>32],
            ['kode'=>'BRG-0A1', 'nama'=>'Kalaras Coffee Lotus Shake','kategori'=>'minuman', 'harga'=>38000, 'stok'=>3],
            ['kode'=>'BRG-001', 'nama'=>'Cappucino Espresso Latte',  'kategori'=>'minuman', 'harga'=>17000, 'stok'=>120],
            ['kode'=>'BRG-002', 'nama'=>'Hot Chocolate',             'kategori'=>'minuman', 'harga'=>37000, 'stok'=>81],
            ['kode'=>'BRG-003', 'nama'=>'Chocolate Milkshake',       'kategori'=>'minuman', 'harga'=>35000, 'stok'=>32],
            ['kode'=>'BRG-004', 'nama'=>'Es Kopi Susu',              'kategori'=>'minuman', 'harga'=>25000, 'stok'=>60],

            // Lainnya
            ['kode'=>'BRG-L01', 'nama'=>'Mineral Water 600ml', 'kategori'=>'lainnya', 'harga'=>8000,  'stok'=>200],
            ['kode'=>'BRG-L02', 'nama'=>'Teh Tarik',           'kategori'=>'lainnya', 'harga'=>15000, 'stok'=>45],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(['kode' => $p['kode']], $p);
        }

        $this->command->info('✅ Products seeded: ' . count($products) . ' produk');
    }
}
