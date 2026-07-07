<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Shipping;
use App\Models\Settings;
use App\Models\Order;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Session;

class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $product;
    protected $shipping;
    protected $settings;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'John Checkout',
            'email' => 'checkout@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->product = Product::create([
            'title' => 'Vitamins',
            'slug' => 'vitamins',
            'price' => 150,
            'stock' => 10,
            'status' => 'active',
            'tax' => 18,
            'weight' => 0.2,
        ]);

        $this->shipping = Shipping::create([
            'type' => 'Uttarakhand',
            'price' => 60,
            'status' => 'active',
        ]);

        // Update the settings row seeded by the base TestCase with Razorpay test keys
        $this->settings = Settings::first();
        $this->settings->update([
            'short_des'           => 'E-Shop description',
            'description'         => 'Detailed e-shop description',
            'logo'                => 'logo.png',
            'photo'               => 'photo.png',
            'address'             => 'Uttarakhand, India',
            'phone'               => '1234567890',
            'email'               => 'shop@example.com',
            'razorpay_client_key' => 'rzp_test_123',
            'razorpay_secret_key' => 'secret_123',
        ]);
    }

    /** @test */
    public function guests_cannot_access_checkout()
    {
        $response = $this->get(route('checkout'));
        $response->assertRedirect(route('login.form'));
    }

    /** @test */
    public function users_can_access_checkout_with_cart()
    {
        $this->actingAs($this->user);

        Cart::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 150,
            'amount' => 150,
        ]);

        $response = $this->get(route('checkout'));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.checkout');
    }

    /** @test */
    public function users_can_save_their_shipping_billing_address()
    {
        $this->actingAs($this->user);

        $response = $this->post(route('user.address.save'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '9999999999',
            'address1' => 'Flat 101, Residency',
            'post_code' => '248001',
            'state' => 'Uttarakhand',
            'city' => 'Dehradun',
            'country' => 'India',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('user_details', [
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone_no' => '9999999999',
        ]);
    }

    /** @test */
    public function checkout_stores_order_successfully_for_cod()
    {
        $this->actingAs($this->user);

        Cart::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
            'price' => 150,
            'amount' => 300,
        ]);

        $response = $this->post('/place-order', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address1' => 'St. Mary Road',
            'phone' => '9876543210',
            'email' => 'john@example.com',
            'shipping' => $this->shipping->id,
            'payment_method' => 'cod',
            'country' => 'India',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'user_id' => $this->user->id,
            'first_name' => 'John',
            'payment_method' => 'cod',
            'payment_status' => 'Unpaid',
            'total_amount' => 360, // 300 (Cart) + 60 (Shipping)
        ]);
    }

    /** @test */
    public function place_order_fails_validation_if_fields_are_missing()
    {
        $this->actingAs($this->user);

        Cart::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 150,
            'amount' => 150,
        ]);

        $response = $this->post('/place-order', [
            'first_name' => '', // Required
            'last_name' => '',  // Required
            'address1' => '',   // Required
            'phone' => 'invalid-phone',
            'email' => 'invalid-email',
        ]);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'address1', 'phone']);
    }

    /** @test */
    public function place_order_fails_if_cart_is_empty()
    {
        $this->actingAs($this->user);

        $response = $this->post('/place-order', [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'address1' => 'Street',
            'phone' => '1234567890',
            'email' => 'john@example.com',
            'country' => 'India',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Cart is Empty !');
    }

    /** @test */
    public function confirm_razorpay_endpoint_returns_json_details()
    {
        $this->actingAs($this->user);

        Cart::create([
            'user_id' => $this->user->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
            'price' => 150,
            'amount' => 150,
            'weight' => 0.2,
        ]);

        $response = $this->postJson('/confirm-razorpay', [
            'state' => $this->shipping->id,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'sub_total' => 150,
            'payment_method' => 'razorpay',
            'total_amount' => 210, // 150 + 60
        ]);
    }
}
