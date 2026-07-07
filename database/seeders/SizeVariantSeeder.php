<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SizeVariant;

class SizeVariantSeeder extends Seeder
{
    /**
     * Seed product size variants for the first product (Ashwagandha Powder).
     */
    public function run()
    {
        $variants = [
            // Product 1 - Ashwagandha Root Powder
            ['product_id' => 1, 'weight' => '100g', 'size' => '100g', 'price' => 349.00, 'sale_price' => 299.00, 'image' => null, 'stock' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 1, 'weight' => '250g', 'size' => '250g', 'price' => 799.00, 'sale_price' => 699.00, 'image' => null, 'stock' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 1, 'weight' => '500g', 'size' => '500g', 'price' => 1499.00, 'sale_price' => 1299.00, 'image' => null, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],

            // Product 2 - Triphala Churna
            ['product_id' => 2, 'weight' => '100g', 'size' => '100g', 'price' => 99.00,  'sale_price' => 89.00,  'image' => null, 'stock' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 2, 'weight' => '200g', 'size' => '200g', 'price' => 199.00, 'sale_price' => 179.00, 'image' => null, 'stock' => 35, 'created_at' => now(), 'updated_at' => now()],

            // Product 3 - Neem Face Wash
            ['product_id' => 3, 'weight' => '100ml', 'size' => '100ml', 'price' => 175.00, 'sale_price' => 149.00, 'image' => null, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 3, 'weight' => '150ml', 'size' => '150ml', 'price' => 249.00, 'sale_price' => 199.00, 'image' => null, 'stock' => 25, 'created_at' => now(), 'updated_at' => now()],

            // Product 5 - Chyawanprash
            ['product_id' => 5, 'weight' => '250g', 'size' => '250g', 'price' => 249.00, 'sale_price' => 220.00, 'image' => null, 'stock' => 45, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 5, 'weight' => '500g', 'size' => '500g', 'price' => 450.00, 'sale_price' => 399.00, 'image' => null, 'stock' => 35, 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => 5, 'weight' => '1kg',  'size' => '1kg',  'price' => 850.00, 'sale_price' => 749.00, 'image' => null, 'stock' => 20, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($variants as $variant) {
            SizeVariant::create($variant);
        }
    }
}
