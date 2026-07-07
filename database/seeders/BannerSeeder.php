<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    /**
     * Seed homepage banners.
     */
    public function run()
    {
        $banners = [
            [
                'title'       => 'Pure Ayurveda, Pure Health',
                'slug'        => 'pure-ayurveda-pure-health',
                'link'        => '/shop',
                'photo'       => null,
                'description' => 'Discover the healing power of ancient Ayurvedic wisdom. Shop authentic herbal products trusted by millions.',
                'status'      => 'active',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Natural Skincare Collection',
                'slug'        => 'natural-skincare-collection',
                'link'        => '/category/skincare-beauty',
                'photo'       => null,
                'description' => 'Glow naturally with our range of herbal skincare products made with neem, turmeric and aloe vera.',
                'status'      => 'active',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Immunity Booster Sale',
                'slug'        => 'immunity-booster-sale',
                'link'        => '/category/herbal-supplements',
                'photo'       => null,
                'description' => 'Up to 20% off on all immunity booster products. Stay healthy the Ayurvedic way.',
                'status'      => 'inactive',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        foreach ($banners as $banner) {
            Banner::create($banner);
        }
    }
}
