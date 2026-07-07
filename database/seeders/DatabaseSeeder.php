<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Run order matters — foreign key dependencies must be satisfied:
     *   users → categories → brands → products → variants/reviews
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            // ─── Core / Auth ──────────────────────────────────────────────
            UsersTableSeeder::class,

            // ─── Site Configuration ───────────────────────────────────────
            SettingsSeeder::class,

            // ─── Catalogue (order matters: parent before child) ───────────
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            SizeVariantSeeder::class,

            // ─── Discounts & Shipping ─────────────────────────────────────
            CouponSeeder::class,
            ShippingSeeder::class,

            // ─── Blog / CMS ───────────────────────────────────────────────
            PostSeeder::class,       // seeds PostCategories, PostTags and Posts
            InformationSeeder::class,

            // ─── Marketing Content ────────────────────────────────────────
            BannerSeeder::class,
            DiseaseSeeder::class,
            SponsoredReviewSeeder::class,

            // ─── User-Generated Content ───────────────────────────────────
            ProductReviewSeeder::class,
        ]);
    }
}
