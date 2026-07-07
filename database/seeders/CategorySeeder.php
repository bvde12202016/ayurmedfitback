<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Seed default Ayurvedic product categories.
     */
    public function run()
    {
        $parents = [
            [
                'title'        => 'Herbal Supplements',
                'slug'         => 'herbal-supplements',
                'summary'      => 'Natural supplements for overall wellness and immunity.',
                'photo'        => null,
                'header_photo' => null,
                'is_parent'    => 1,
                'show'         => 1,
                'show_home'    => 1,
                'featured_home'=> 1,
                'sort_id'      => 10,
                'icon'         => 'fa-leaf',
                'status'       => 'active',
                'parent_id'    => null,
                'added_by'     => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'title'        => 'Skincare & Beauty',
                'slug'         => 'skincare-beauty',
                'summary'      => 'Ayurvedic skincare, face packs, oils and beauty products.',
                'photo'        => null,
                'header_photo' => null,
                'is_parent'    => 1,
                'show'         => 1,
                'show_home'    => 1,
                'featured_home'=> 1,
                'sort_id'      => 9,
                'icon'         => 'fa-spa',
                'status'       => 'active',
                'parent_id'    => null,
                'added_by'     => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'title'        => 'Hair Care',
                'slug'         => 'hair-care',
                'summary'      => 'Natural hair oils, shampoos and treatments.',
                'photo'        => null,
                'header_photo' => null,
                'is_parent'    => 1,
                'show'         => 1,
                'show_home'    => 1,
                'featured_home'=> 0,
                'sort_id'      => 8,
                'icon'         => 'fa-wind',
                'status'       => 'active',
                'parent_id'    => null,
                'added_by'     => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'title'        => 'Digestive Health',
                'slug'         => 'digestive-health',
                'summary'      => 'Churna, Triphala, ghee and digestive aids.',
                'photo'        => null,
                'header_photo' => null,
                'is_parent'    => 1,
                'show'         => 1,
                'show_home'    => 0,
                'featured_home'=> 0,
                'sort_id'      => 7,
                'icon'         => 'fa-seedling',
                'status'       => 'active',
                'parent_id'    => null,
                'added_by'     => 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ];

        foreach ($parents as $parent) {
            Category::create($parent);
        }

        // Sub-categories for Herbal Supplements (parent_id = 1)
        $children = [
            ['title' => 'Immunity Boosters',   'slug' => 'immunity-boosters',   'summary' => '', 'is_parent' => 0, 'show' => 1, 'show_home' => 0, 'featured_home' => 0, 'sort_id' => 5, 'icon' => null, 'status' => 'active', 'parent_id' => 1, 'added_by' => 1],
            ['title' => 'Stress & Sleep',      'slug' => 'stress-sleep',        'summary' => '', 'is_parent' => 0, 'show' => 1, 'show_home' => 0, 'featured_home' => 0, 'sort_id' => 4, 'icon' => null, 'status' => 'active', 'parent_id' => 1, 'added_by' => 1],
            ['title' => 'Face Wash & Creams',  'slug' => 'face-wash-creams',    'summary' => '', 'is_parent' => 0, 'show' => 1, 'show_home' => 0, 'featured_home' => 0, 'sort_id' => 3, 'icon' => null, 'status' => 'active', 'parent_id' => 2, 'added_by' => 1],
            ['title' => 'Herbal Hair Oils',    'slug' => 'herbal-hair-oils',    'summary' => '', 'is_parent' => 0, 'show' => 1, 'show_home' => 0, 'featured_home' => 0, 'sort_id' => 2, 'icon' => null, 'status' => 'active', 'parent_id' => 3, 'added_by' => 1],
        ];

        foreach ($children as $child) {
            Category::create(array_merge($child, ['photo' => null, 'header_photo' => null, 'created_at' => now(), 'updated_at' => now()]));
        }
    }
}
