<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Disease;

class DiseaseSeeder extends Seeder
{
    /**
     * Seed common health conditions/diseases for product filtering.
     */
    public function run()
    {
        $diseases = [
            ['title' => 'Diabetes',          'image' => null, 'show_home' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Arthritis',         'image' => null, 'show_home' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'High Blood Pressure','image' => null, 'show_home' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Digestive Issues',  'image' => null, 'show_home' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Skin Disorders',    'image' => null, 'show_home' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Stress & Anxiety',  'image' => null, 'show_home' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Hair Loss',         'image' => null, 'show_home' => 0, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Immunity Weakness', 'image' => null, 'show_home' => 0, 'status' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach ($diseases as $disease) {
            Disease::create($disease);
        }
    }
}
