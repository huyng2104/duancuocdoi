<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Áo thun nam cao cấp',
            'slug' => 'ao-thun-nam-cao-cap',
            'description' => 'Áo thun cotton 100%, thoáng mát, bền đẹp. Thiết kế đơn giản nhưng tinh tế, phù hợp với mọi hoàn cảnh.',
            'price' => 150000,
            'sku' => 'AO-001',
            'stock' => 100,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Quần jean nam',
            'slug' => 'quan-jean-nam',
            'description' => 'Quần jean nam chất liệu denim cao cấp, co giãn tốt, bền bỉ.',
            'price' => 250000,
            'sku' => 'JEAN-001',
            'stock' => 50,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Giày sneaker unisex',
            'slug' => 'giay-sneaker-unisex',
            'description' => 'Giày sneaker thoáng khí, đế êm, phù hợp đi hàng ngày.',
            'price' => 350000,
            'sku' => 'SHOE-001',
            'stock' => 30,
            'is_active' => true,
        ]);
    }
}
