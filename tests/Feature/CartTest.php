<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Shipping;
use App\Models\SizeVariant;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'title' => 'T-Shirt',
            'slug' => 't-shirt',
            'price' => 200,
            'stock' => 10,
            'status' => 'active',
        ]);
    }

    /** @test */
    public function guests_are_redirected_when_viewing_cart()
    {
        $response = $this->get(route('cart'));
        $response->assertRedirect(route('login.form'));
    }

    /** @test */
    public function logged_in_users_can_view_cart()
    {
        $this->actingAs($this->user);

        $response = $this->get(route('cart'));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.cart');
    }

    /** @test */
    public function users_can_add_item_to_cart_via_get_route()
    {
        $this->actingAs($this->user);

        $response = $this->get(route('add-to-cart', $this->product->slug));
        $response->assertRedirect();
        
        $this->assertDatabaseHas('carts', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 200,
        ]);
    }

    /** @test */
    public function users_can_add_item_with_quantity_via_post_route()
    {
        $this->actingAs($this->user);

        $response = $this->post(route('single-add-to-cart'), [
            'slug' => $this->product->slug,
            'qty' => 3,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('carts', [
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 3,
        ]);
    }

    /** @test */
    public function users_cannot_add_item_exceeding_stock()
    {
        $this->actingAs($this->user);

        $response = $this->post(route('single-add-to-cart'), [
            'slug' => $this->product->slug,
            'qty' => 15, // Stock is 10
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('carts', [
            'user_id' => $this->user->id,
        ]);
    }

    /** @test */
    public function users_can_update_cart_quantities()
    {
        $this->actingAs($this->user);

        $cart = Cart::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 200,
            'amount' => 200,
        ]);

        $response = $this->post(route('cart.update'), [
            'qty_id' => [$cart->id],
            'quant' => [2],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('carts', [
            'id' => $cart->id,
            'quantity' => 2,
        ]);
    }

    /** @test */
    public function users_can_delete_item_from_cart()
    {
        $this->actingAs($this->user);

        $cart = Cart::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 200,
            'amount' => 200,
        ]);

        $response = $this->get(route('cart-delete', $cart->id));
        $response->assertRedirect();
        $this->assertDatabaseMissing('carts', [
            'id' => $cart->id,
        ]);
    }

    /** @test */
    public function shipping_cost_is_calculated_correctly()
    {
        $shipping = Shipping::create([
            'type' => 'Uttarakhand',
            'price' => 80,
            'status' => 'active',
        ]);

        // Cart is empty, so total is < 1000. Under 1000, returns standard shipping price.
        $this->actingAs($this->user);
        $response = $this->post('/shipping-cost', [
            'state' => $shipping->id,
            'cart_weight' => 0.5,
        ]);

        $response->assertStatus(200);
        $response->assertSee('80');
    }
}
