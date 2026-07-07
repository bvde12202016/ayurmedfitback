<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Post;
use App\Models\PostCategory;

class FrontBlogProductDetailTest extends TestCase
{
    use RefreshDatabase;

    protected $category;
    protected $brand;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'title' => 'Herbs',
            'slug' => 'herbs',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $this->brand = Brand::create([
            'title' => 'AyurBrand',
            'slug' => 'ayurbrand',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'title' => 'Organic Tulsi',
            'slug' => 'organic-tulsi',
            'cat_id' => $this->category->id,
            'brand_id' => $this->brand->id,
            'price' => 150,
            'discount' => 10,
            'stock' => 10,
            'status' => 'active',
            'summary' => 'Tulsi powder',
            'description' => 'Detailed tulsi description',
        ]);
    }

    /** @test */
    public function home_page_renders_successfully()
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.index');
    }

    /** @test */
    public function shop_products_page_displays_active_products_sorted()
    {
        $response = $this->get(route('products', ['sort' => 'price_asc']));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.shop');
        $response->assertSee('Organic Tulsi');
    }

    /** @test */
    public function product_detail_page_loads_by_slug()
    {
        $response = $this->get(route('product-detail', $this->product->slug));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.product_detail');
        $response->assertSee('Organic Tulsi');
    }

    /** @test */
    public function search_endpoint_returns_matching_products()
    {
        $response = $this->get(route('search', ['search' => 'Tulsi']));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.search');
        $response->assertSee('Organic Tulsi');
    }

    /** @test */
    public function blog_landing_page_lists_posts()
    {
        $postCategory = PostCategory::create([
            'title' => 'Ayurveda Tips',
            'slug' => 'ayurveda-tips',
            'status' => 'active',
        ]);

        $user = \App\User::create([
            'id' => 1,
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $post = Post::create([
            'title' => 'Healthy Living Guide',
            'slug' => 'healthy-living-guide',
            'post_cat_id' => $postCategory->id,
            'summary' => 'A guide to living healthy.',
            'description' => 'Detailed healthy guidelines.',
            'status' => 'active',
            'added_by' => $user->id,
        ]);

        $response = $this->get(route('blog'));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.blog');
        $response->assertSee('Healthy Living Guide');
    }
}
