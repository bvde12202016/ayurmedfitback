<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Settings;
use App\Models\Subscribe;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $settings;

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

        // Update the existing settings row seeded by the base TestCase
        $this->settings = Settings::first();
        $this->settings->update([
            'short_des'   => 'Shop description',
            'description' => 'Detailed description',
            'logo'        => 'logo.png',
            'photo'       => 'photo.png',
            'address'     => 'Uttarakhand, India',
            'phone'       => '1234567890',
            'email'       => 'shop@example.com',
        ]);
    }

    /** @test */
    public function admins_can_view_settings_page()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.settings'));
        $response->assertStatus(200);
        $response->assertViewIs('backend.setting');
    }

    /** @test */
    public function admins_can_update_settings()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.settings.update'), [
            'short_des' => 'Updated Description',
            'description' => 'Updated Long Description',
            'address' => 'Dehradun, Uttarakhand, India',
            'phone' => '9999999999',
            'email' => 'updated-shop@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('settings', [
            'id' => $this->settings->id,
            'short_des' => 'Updated Description',
            'email' => 'updated-shop@example.com',
        ]);
    }

    /** @test */
    public function public_can_subscribe_to_newsletter()
    {
        $response = $this->post(route('subscribe'), [
            'email' => 'subscriber@example.com',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => 'Successfully Subscribed!',
        ]);

        $this->assertDatabaseHas('subscribe', [
            'email' => 'subscriber@example.com',
        ]);
    }

    /** @test */
    public function admins_can_view_subscribers_and_download_csv()
    {
        $this->actingAs($this->admin);

        Subscribe::create([
            'email' => 'subscriber@example.com',
        ]);

        $response = $this->get(route('admin.subscribe'));
        $response->assertStatus(200);
        $response->assertViewIs('backend.subscribe');

        $downloadResponse = $this->post(route('admin.subscribe.upload'));
        $downloadResponse->assertHeader('Content-Type', 'application/csv');
    }
}
