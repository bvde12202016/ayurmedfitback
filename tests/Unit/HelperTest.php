<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Message;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Settings;
use App\Models\Shipping;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Helper;

class HelperTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_retrieves_only_unread_messages_sorted_by_date()
    {
        $readMessage = Message::create([
            'name' => 'Read User',
            'subject' => 'Subject 1',
            'email' => 'read@example.com',
            'message' => 'Hello',
            'read_at' => now(),
        ]);

        $unreadMessage1 = Message::create([
            'name' => 'Unread User 1',
            'subject' => 'Subject 2',
            'email' => 'unread1@example.com',
            'message' => 'Hello 2',
        ]);
        $unreadMessage1->created_at = now()->subDay();
        $unreadMessage1->save();

        $unreadMessage2 = Message::create([
            'name' => 'Unread User 2',
            'subject' => 'Subject 3',
            'email' => 'unread2@example.com',
            'message' => 'Hello 3',
        ]);
        $unreadMessage2->created_at = now();
        $unreadMessage2->save();

        $messages = Helper::messageList();

        $this->assertCount(2, $messages);
        $this->assertEquals($unreadMessage2->id, $messages->first()->id);
        $this->assertEquals($unreadMessage1->id, $messages->last()->id);
    }

    /** @test */
    public function it_filters_product_categories_correctly()
    {
        $categoryWithProducts = Category::create([
            'title' => 'Cat With Products',
            'slug' => 'cat-with-products',
            'status' => 'active',
        ]);

        $categoryWithoutProducts = Category::create([
            'title' => 'Cat Without Products',
            'slug' => 'cat-without-products',
            'status' => 'active',
        ]);

        Product::create([
            'title' => 'Sample Product',
            'slug' => 'sample-product',
            'cat_id' => $categoryWithProducts->id,
            'price' => 100,
            'stock' => 10,
            'status' => 'active',
        ]);

        $allCategories = Helper::productCategoryList('all');
        $this->assertCount(2, $allCategories);

        $hasProductsCategories = Helper::productCategoryList('has_products');
        $this->assertCount(1, $hasProductsCategories);
        $this->assertEquals($categoryWithProducts->id, $hasProductsCategories->first()->id);
    }

    /** @test */
    public function it_calculates_cart_count_and_total_price_for_user()
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $product = Product::create([
            'title' => 'Sample Product',
            'slug' => 'sample-product',
            'price' => 100,
            'stock' => 10,
            'status' => 'active',
        ]);

        Cart::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
            'amount' => 200,
        ]);

        $this->assertEquals(0, Helper::cartCount());
        $this->assertEquals(0, Helper::totalCartPrice());

        Auth::login($user);

        $this->assertEquals(2, Helper::cartCount());
        $this->assertEquals(200, Helper::totalCartPrice());
        $this->assertCount(1, Helper::getAllProductFromCart());
    }

    /** @test */
    public function it_calculates_wishlist_count_and_total_price_for_user()
    {
        $user = User::create([
            'name' => 'User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $product = Product::create([
            'title' => 'Sample Product',
            'slug' => 'sample-product',
            'price' => 100,
            'stock' => 10,
            'status' => 'active',
        ]);

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 100,
            'amount' => 100,
        ]);

        $this->assertEquals(0, Helper::wishlistCount());
        $this->assertEquals(0, Helper::totalWishlistPrice());

        Auth::login($user);

        $this->assertEquals(1, Helper::wishlistCount());
        $this->assertEquals(100, Helper::totalWishlistPrice());
        $this->assertCount(1, Helper::getAllProductFromWishlist());
    }

    /** @test */
    public function it_retrieves_marquee_setting()
    {
        $settings = Settings::first();
        $settings->update([
            'marquee' => 'Breaking News',
        ]);

        $setting = Helper::get_setting('marquee');
        $this->assertEquals('Breaking News', $setting);
    }
}
