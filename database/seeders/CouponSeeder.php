<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coupon;

class CouponSeeder extends Seeder
{
    /**
     * Seed demo discount coupons.
     */
    public function run()
    {
        $coupons = [
            [
                'code'           => 'AYUR10',
                'type'           => 'percent',
                'target_type'    => null,
                'target_type_id' => null,
                'min_cart_value' => 299.00,
                'value'          => 10.00,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'code'           => 'FLAT50',
                'type'           => 'fixed',
                'target_type'    => null,
                'target_type_id' => null,
                'min_cart_value' => 499.00,
                'value'          => 50.00,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'code'           => 'HEALTH20',
                'type'           => 'percent',
                'target_type'    => null,
                'target_type_id' => null,
                'min_cart_value' => 799.00,
                'value'          => 20.00,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'code'           => 'NEWUSER',
                'type'           => 'fixed',
                'target_type'    => null,
                'target_type_id' => null,
                'min_cart_value' => 199.00,
                'value'          => 75.00,
                'status'         => 'inactive',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create($coupon);
        }
    }
}
