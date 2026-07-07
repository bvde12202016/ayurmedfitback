<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guests_can_view_login_page()
    {
        $response = $this->get(route('login.form'));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.login');
    }

    /** @test */
    public function users_can_login_with_valid_credentials()
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('user', 'john@example.com');
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function users_cannot_login_with_invalid_credentials()
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $response = $this->post(route('login.submit'), [
            'email' => 'john@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    /** @test */
    public function users_can_logout()
    {
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $this->actingAs($user);

        $response = $this->get(route('user.logout'));
        $response->assertRedirect();
        $response->assertSessionMissing('user');
        $this->assertGuest();
    }

    /** @test */
    public function guests_can_view_registration_page()
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
        $response->assertViewIs('frontend.pages.login');
    }

    /** @test */
    public function guest_can_register_successfully()
    {
        $response = $this->post(route('register.submit'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('user', 'jane@example.com');
        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'name' => 'Jane Doe',
            'status' => 'active',
        ]);
    }

    /** @test */
    public function registration_requires_name_email_and_confirmed_password()
    {
        $response = $this->post(route('register.submit'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }
}
