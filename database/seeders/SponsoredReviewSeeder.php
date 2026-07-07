<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SponsoredReview;

class SponsoredReviewSeeder extends Seeder
{
    /**
     * Seed customer testimonials / sponsored reviews.
     */
    public function run()
    {
        $reviews = [
            [
                'name'       => 'Priya Sharma',
                'review'     => 'AyurMedFit products have completely changed my health journey. The Ashwagandha powder is absolutely genuine and I feel so much better after using it for a month.',
                'photo'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Rahul Verma',
                'review'     => 'I have been using Triphala Churna from AyurMedFit for 3 months now. My digestion has improved tremendously. Highly recommend this store for authentic Ayurvedic products.',
                'photo'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Anita Singh',
                'review'     => 'The Brahmi Hair Oil is amazing! My hair fall has reduced significantly. The product quality is top-notch and delivery was super fast.',
                'photo'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Dr. Suresh Nair',
                'review'     => 'As an Ayurvedic practitioner, I trust AyurMedFit for sourcing quality herbal products for my patients. The Chyawanprash is excellent and 100% authentic.',
                'photo'      => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($reviews as $review) {
            SponsoredReview::create($review);
        }
    }
}
