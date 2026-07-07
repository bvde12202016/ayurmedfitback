<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Seed the settings table with default site configuration.
     */
    public function run()
    {
        DB::table('settings')->insert([
            'id'                  => 1,
            'title'               => 'AyurMedFit',
            'short_des'           => 'Natural Ayurvedic Health Products',
            'description'         => 'AyurMedFit is your trusted online store for authentic Ayurvedic medicines, herbal products, and wellness solutions.',
            'logo'                => null,
            'photo'               => null,
            'photo_1'             => null,
            'photo_2'             => null,
            'photo_3'             => null,
            'photo_4'             => null,
            'banner_1'            => null,
            'banner_2'            => null,
            'address'             => '123 Herbal Lane, Wellness City, India',
            'phone'               => '+91-9876543210',
            'email'               => 'info@ayurmedfit.com',
            'twitter'             => 'https://twitter.com/ayurmedfit',
            'facebook'            => 'https://facebook.com/ayurmedfit',
            'instagram'           => 'https://instagram.com/ayurmedfit',
            'linked_in'           => 'https://linkedin.com/company/ayurmedfit',
            'marquee'             => 'Free shipping on orders above ₹499! Use code AYUR10 for 10% off your first order.',
            'bottom_logo'         => null,
            'banner_title'        => 'Pure Ayurveda, Pure Health',
            'banner_highlight'    => 'Trusted by 10,000+ customers',
            'banner_link'         => '/shop',
            'brand_image'         => null,
            'health_image'        => null,
            'dynamic_line'        => 'Free Delivery on Orders Above ₹499 | Authentic Ayurvedic Products | COD Available',
            'google_client_id'    => null,
            'google_client_secret'=> null,
            'google_redirect'     => null,
            'razorpay_secret_key' => null,
            'razorpay_client_key' => null,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);
    }
}
