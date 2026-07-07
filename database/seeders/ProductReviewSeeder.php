<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductReview;

class ProductReviewSeeder extends Seeder
{
    /**
     * Seed sample product reviews.
     */
    public function run()
    {
        $reviews = [
            [
                'user_id'    => 2,
                'name'       => 'User',
                'email'      => 'user@gmail.com',
                'product_id' => 1,
                'image'      => null,
                'rate'       => 5,
                'review'     => 'Excellent product! I have been taking Ashwagandha for 3 weeks and I can already feel the difference in my energy levels. Highly recommend!',
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id'    => 2,
                'name'       => 'User',
                'email'      => 'user@gmail.com',
                'product_id' => 2,
                'image'      => null,
                'rate'       => 4,
                'review'     => 'Good quality Triphala. My digestion has improved. Would love if they offered a capsule version too.',
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id'    => 2,
                'name'       => 'User',
                'email'      => 'user@gmail.com',
                'product_id' => 3,
                'image'      => null,
                'rate'       => 5,
                'review'     => 'The neem face wash is amazing! My skin feels clean and fresh. No harsh chemicals. Absolutely love it.',
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id'    => null,
                'name'       => 'Kavita Mehta',
                'email'      => 'kavita@example.com',
                'product_id' => 5,
                'image'      => null,
                'rate'       => 5,
                'review'     => 'Best Chyawanprash I have ever tasted! My whole family loves it. Will definitely order again.',
                'status'     => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($reviews as $review) {
            ProductReview::create($review);
        }
    }
}
