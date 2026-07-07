<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Seed blog categories, tags and sample posts.
     */
    public function run()
    {
        // Post Categories
        $categories = [
            ['title' => 'Ayurveda',          'slug' => 'ayurveda',          'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Health Tips',        'slug' => 'health-tips',       'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Herbal Remedies',    'slug' => 'herbal-remedies',   'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Wellness Lifestyle', 'slug' => 'wellness-lifestyle','status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ];
        foreach ($categories as $cat) {
            PostCategory::create($cat);
        }

        // Post Tags
        $tags = [
            ['title' => 'Immunity',    'slug' => 'immunity',    'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Herbs',       'slug' => 'herbs',       'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Detox',       'slug' => 'detox',       'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Ayurveda',    'slug' => 'ayurveda-tag','status' => 'active', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Skin Care',   'slug' => 'skin-care',   'status' => 'active', 'created_at' => now(), 'updated_at' => now()],
        ];
        foreach ($tags as $tag) {
            PostTag::create($tag);
        }

        // Blog Posts
        $posts = [
            [
                'title'          => '5 Benefits of Ashwagandha You Must Know',
                'slug'           => '5-benefits-of-ashwagandha-you-must-know',
                'summary'        => 'Ashwagandha has been used in Ayurveda for over 3,000 years. Discover how this ancient herb can transform your health.',
                'description'    => '<p>Ashwagandha (Withania somnifera), also known as Indian Ginseng, is one of the most important herbs in Ayurveda. It is classified as an adaptogen, meaning it helps your body manage stress. Here are 5 remarkable benefits...</p><h3>1. Reduces Stress and Anxiety</h3><p>Multiple studies confirm that Ashwagandha significantly reduces cortisol levels.</p><h3>2. Boosts Athletic Performance</h3><p>It improves physical performance, strength and oxygen utilization.</p>',
                'quote'          => 'Let food be thy medicine and medicine be thy food.',
                'photo'          => null,
                'featured_photo' => null,
                'tags'           => 'immunity',
                'post_cat_id'    => 1,
                'post_tag_id'    => 1,
                'added_by'       => 1,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'title'          => 'Triphala: The Ancient Detox Formula',
                'slug'           => 'triphala-the-ancient-detox-formula',
                'summary'        => 'Triphala has been used as a gentle internal cleanser for over 1,000 years. Learn how this three-fruit combination works.',
                'description'    => '<p>Triphala is a classical Ayurvedic formulation composed of three fruits: Amalaki, Bibhitaki, and Haritaki. These three fruits work synergistically to cleanse the digestive tract while nourishing the tissues...</p>',
                'quote'          => 'A healthy outside starts from the inside.',
                'photo'          => null,
                'featured_photo' => null,
                'tags'           => 'detox',
                'post_cat_id'    => 3,
                'post_tag_id'    => 3,
                'added_by'       => 1,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'title'          => 'Best Ayurvedic Skincare Routine for Glowing Skin',
                'slug'           => 'best-ayurvedic-skincare-routine-for-glowing-skin',
                'summary'        => 'Follow this simple 5-step Ayurvedic skincare routine for naturally glowing, healthy skin throughout the year.',
                'description'    => '<p>Ayurveda teaches us that beautiful skin is a reflection of internal health. This skincare routine combines ancient wisdom with modern application...</p>',
                'quote'          => 'Natural beauty is the best beauty.',
                'photo'          => null,
                'featured_photo' => null,
                'tags'           => 'skin-care',
                'post_cat_id'    => 2,
                'post_tag_id'    => 5,
                'added_by'       => 1,
                'status'         => 'active',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ];

        foreach ($posts as $post) {
            Post::create($post);
        }
    }
}
