<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Product;
use App\Models\Category;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->category = Category::create([
            'title' => 'Supplements',
            'slug' => 'supplements',
            'is_parent' => 1,
            'status' => 'active',
        ]);
    }

    /** @test */
    public function admins_can_view_product_listing()
    {
        $this->actingAs($this->admin);

        $product = Product::create([
            'title' => 'Herbal Powder',
            'slug' => 'herbal-powder',
            'cat_id' => $this->category->id,
            'price' => 120,
            'stock' => 10,
            'status' => 'active',
        ]);

        $response = $this->get(route('admin.product.index'));
        $response->assertStatus(200);
        $response->assertViewIs('backend.product.index');
        $response->assertSee('Herbal Powder');
    }

    /** @test */
    public function admins_can_store_a_product()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.product.store'), [
            'title' => 'Ashwagandha',
            'cat_id' => $this->category->id,
            'price' => 300,
            'stock' => 50,
            'weight' => 0.5,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('admin.product.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('products', [
            'title' => 'Ashwagandha',
            'slug' => 'ashwagandha',
            'price' => 300,
        ]);
    }

    /** @test */
    public function product_store_validation_fails_for_invalid_input()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.product.store'), [
            'title' => '',
            'price' => 'invalid-price',
            'stock' => 'invalid-stock',
        ]);

        $response->assertSessionHasErrors(['title', 'price', 'stock']);
    }

    /** @test */
    public function admins_can_toggle_new_arrival_status()
    {
        $this->actingAs($this->admin);

        $product = Product::create([
            'title' => 'Herbal Powder',
            'slug' => 'herbal-powder',
            'cat_id' => $this->category->id,
            'price' => 120,
            'stock' => 10,
            'status' => 'active',
            'new_arrival' => 0,
        ]);

        $response = $this->get('/admin/product/new_arrival/' . $product->id);
        $response->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'new_arrival' => 1,
        ]);
    }

    /** @test */
    public function admins_can_retrieve_product_details_json()
    {
        $this->actingAs($this->admin);

        $product = Product::create([
            'title' => 'Tulsi Tea',
            'slug' => 'tulsi-tea',
            'cat_id' => $this->category->id,
            'price' => 90,
            'stock' => 100,
            'status' => 'active',
        ]);

        $response = $this->get(route('admin.getdetails', ['product_id' => $product->id]));
        $response->assertStatus(200);
        $response->assertSee('Tulsi Tea');
    }
}
