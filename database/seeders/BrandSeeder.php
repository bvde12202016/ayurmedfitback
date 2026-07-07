<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Seed popular Ayurvedic brands.
     */
    public function run()
    {
        $brands = [
            ['title' => 'Himalaya',    'slug' => 'himalaya',    'image' => null, 'banner_image' => null, 'show_home' => 1, 'status' => 'active'],
            ['title' => 'Dabur',       'slug' => 'dabur',       'image' => null, 'banner_image' => null, 'show_home' => 1, 'status' => 'active'],
            ['title' => 'Baidyanath',  'slug' => 'baidyanath',  'image' => null, 'banner_image' => null, 'show_home' => 1, 'status' => 'active'],
            ['title' => 'Patanjali',   'slug' => 'patanjali',   'image' => null, 'banner_image' => null, 'show_home' => 1, 'status' => 'active'],
            ['title' => 'Zandu',       'slug' => 'zandu',       'image' => null, 'banner_image' => null, 'show_home' => 0, 'status' => 'active'],
            ['title' => 'AyurMedFit',  'slug' => 'ayurmedfit',  'image' => null, 'banner_image' => null, 'show_home' => 1, 'status' => 'active'],
        ];

        foreach ($brands as $brand) {
            Brand::create(array_merge($brand, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
