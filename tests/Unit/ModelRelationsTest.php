<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use App\Models\Shipping;
use App\Models\Coupon;
use App\Models\Wishlist;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_user_has_many_orders()
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-12345',
            'sub_total' => 500,
            'quantity' => 2,
            'total_amount' => 500,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'country' => 'India',
            'address1' => 'Street 1',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'new',
        ]);

        $this->assertCount(1, $user->orders);
        $this->assertEquals($order->id, $user->orders->first()->id);
        $this->assertEquals($user->id, $order->user->id);
    }

    /** @test */
    public function an_order_has_cart_info_and_relationships()
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $shipping = Shipping::create([
            'type' => 'Standard',
            'price' => 50,
            'status' => 'active',
        ]);

        $coupon = Coupon::create([
            'code' => 'DISCOUNT10',
            'type' => 'fixed',
            'value' => 10,
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-54321',
            'sub_total' => 100,
            'quantity' => 1,
            'shipping_id' => $shipping->id,
            'coupon' => $coupon->id,
            'total_amount' => 140,
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '9876543210',
            'country' => 'India',
            'address1' => 'Street 2',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'new',
        ]);

        $product = Product::create([
            'title' => 'Product 1',
            'slug' => 'product-1',
            'price' => 100,
            'stock' => 5,
            'status' => 'active',
        ]);

        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'quantity' => 1,
            'price' => 100,
            'amount' => 100,
        ]);

        $this->assertEquals($shipping->id, $order->shipping->id);
        $this->assertEquals($coupon->id, $order->coupons->id);
        $this->assertCount(1, $order->cart_info);
        $this->assertEquals($product->id, $order->cart_info->first()->product->id);
    }

    /** @test */
    public function a_category_has_many_products()
    {
        $category = Category::create([
            'title' => 'Electronics',
            'slug' => 'electronics',
            'status' => 'active',
        ]);

        $product = Product::create([
            'title' => 'Laptop',
            'slug' => 'laptop',
            'cat_id' => $category->id,
            'price' => 1000,
            'stock' => 10,
            'status' => 'active',
        ]);

        $this->assertCount(1, $category->products);
        $this->assertEquals($product->id, $category->products->first()->id);
    }
}
