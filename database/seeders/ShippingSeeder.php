<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shipping;

class ShippingSeeder extends Seeder
{
    /**
     * Seed shipping methods.
     */
    public function run()
    {
        $shippings = [
            ['type' => 'Standard Delivery',  'price' => 49.00,  'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Express Delivery',   'price' => 99.00,  'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Free Shipping',      'price' => 0.00,   'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['type' => 'Same Day Delivery',  'price' => 199.00, 'status' => 'inactive', 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($shippings as $shipping) {
            Shipping::create($shipping);
        }
    }
}
