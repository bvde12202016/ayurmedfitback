<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;
    protected $order;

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

        $this->user = User::create([
            'name' => 'John Customer',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->order = Order::create([
            'user_id' => $this->user->id,
            'order_number' => 'AMF-ON/22-23/0001',
            'sub_total' => 200,
            'quantity' => 1,
            'total_amount' => 200,
            'first_name' => 'John',
            'last_name' => 'Customer',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'country' => 'India',
            'address1' => 'Street Road 1',
            'payment_method' => 'cod',
            'payment_status' => 'unpaid',
            'status' => 'new',
        ]);
    }

    /** @test */
    public function admins_can_view_orders_index()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.order.index'));
        $response->assertStatus(200);
        $response->assertViewIs('backend.order.index');
        $response->assertSee('AMF-ON/22-23/0001');
    }

    /** @test */
    public function admins_can_view_order_details()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.order.show', $this->order->id));
        $response->assertStatus(200);
        $response->assertViewIs('backend.order.show');
        $response->assertSee('John Customer');
    }

    /** @test */
    public function admins_can_update_order_status_to_cancel()
    {
        $this->actingAs($this->admin);

        $response = $this->put(route('admin.order.update', $this->order->id), [
            'status' => 'cancel',
        ]);

        $response->assertRedirect(route('admin.order.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'id' => $this->order->id,
            'status' => 'cancel',
        ]);
    }

    /** @test */
    public function admins_can_download_orders_as_csv()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.order-download'));
        $response->assertHeader('Content-Type', 'application/csv');
    }
}
