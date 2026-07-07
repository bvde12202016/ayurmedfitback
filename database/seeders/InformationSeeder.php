<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Information;

class InformationSeeder extends Seeder
{
    /**
     * Seed static information pages (About Us, Privacy Policy, Terms, etc.).
     */
    public function run()
    {
        $pages = [
            [
                'title'       => 'About Us',
                'slug'        => 'about-us',
                'photo'       => null,
                'description' => '<h2>About AyurMedFit</h2><p>AyurMedFit is a leading online Ayurvedic health store dedicated to bringing you the finest natural and herbal products. Founded with a mission to promote holistic wellness, we source our products from certified Ayurvedic manufacturers across India.</p><p>We believe that good health is not just the absence of disease but a state of complete physical, mental and social well-being. That\'s why every product on our platform is carefully vetted for quality, purity and efficacy.</p>',
                'status'      => 'active',
                'head'        => 0,
                'shop'        => 0,
                'help'        => 0,
                'company'     => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Privacy Policy',
                'slug'        => 'privacy-policy',
                'photo'       => null,
                'description' => '<h2>Privacy Policy</h2><p>AyurMedFit is committed to protecting your personal information. This policy explains how we collect, use and safeguard your data when you visit our website or place orders.</p><h3>Information We Collect</h3><p>We collect name, email, shipping address and payment information required to process your orders. We never sell your personal data to third parties.</p>',
                'status'      => 'active',
                'head'        => 0,
                'shop'        => 0,
                'help'        => 1,
                'company'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Terms & Conditions',
                'slug'        => 'terms-conditions',
                'photo'       => null,
                'description' => '<h2>Terms & Conditions</h2><p>By using our website and purchasing products, you agree to the following terms and conditions. Please read them carefully before placing any order.</p><h3>Orders & Payments</h3><p>All orders are subject to product availability. We accept COD, Razorpay and other digital payment methods.</p>',
                'status'      => 'active',
                'head'        => 0,
                'shop'        => 0,
                'help'        => 1,
                'company'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Return Policy',
                'slug'        => 'return-policy',
                'photo'       => null,
                'description' => '<h2>Return & Refund Policy</h2><p>We want you to be completely satisfied with your purchase. If you are not happy with a product, you may return it within 7 days of delivery for a full refund or replacement, subject to the following conditions.</p>',
                'status'      => 'active',
                'head'        => 0,
                'shop'        => 1,
                'help'        => 0,
                'company'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Shipping Information',
                'slug'        => 'shipping-information',
                'photo'       => null,
                'description' => '<h2>Shipping Information</h2><p>We ship pan-India through trusted courier partners. Standard delivery takes 3–7 business days. Express delivery is available for select pin codes.</p><p>Free shipping on orders above ₹499.</p>',
                'status'      => 'active',
                'head'        => 0,
                'shop'        => 1,
                'help'        => 0,
                'company'     => 0,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ];

        foreach ($pages as $page) {
            Information::create($page);
        }
    }
}
