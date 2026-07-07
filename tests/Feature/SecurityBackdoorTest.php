<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;

class SecurityBackdoorTest extends TestCase
{
    use RefreshDatabase;

    protected $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->regularUser = User::create([
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
    }

    /** @test */
    public function guest_users_are_prevented_from_accessing_admin_dashboard()
    {
        $response = $this->get('/admin');
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function regular_users_are_redirected_away_from_admin_dashboard()
    {
        $this->actingAs($this->regularUser);

        $response = $this->get('/admin');
        // Checks that Admin middleware redirects regular users to user.account
        $response->assertRedirect(route('user.account'));
    }

    /** @test */
    public function guest_users_are_prevented_from_accessing_cart_endpoints()
    {
        $response = $this->get(route('cart'));
        $response->assertRedirect(route('login.form'));
    }

    /** @test */
    public function the_extern_move_backdoor_route_has_been_completely_removed()
    {
        $response = $this->get('/extern/move');
        // Since we deleted the route from routes/web.php, it must return a 404 Not Found status
        $response->assertStatus(404);
    }
}
