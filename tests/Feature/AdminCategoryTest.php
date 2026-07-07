<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\User;
use App\Models\Category;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;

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
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
    }

    /** @test */
    public function guests_cannot_access_categories_index()
    {
        $response = $this->get(route('admin.category.index'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function regular_users_cannot_access_categories_index()
    {
        $this->actingAs($this->user);
        $response = $this->get(route('admin.category.index'));
        // Checks that non-admins get redirected back to user account
        $response->assertRedirect(route('user.account'));
    }

    /** @test */
    public function admins_can_view_categories_list()
    {
        $this->actingAs($this->admin);

        $category = Category::create([
            'title' => 'Herbal Remedies',
            'slug' => 'herbal-remedies',
            'status' => 'active',
        ]);

        $response = $this->get(route('admin.category.index'));
        $response->assertStatus(200);
        $response->assertViewIs('backend.category.index');
        $response->assertSee('Herbal Remedies');
    }

    /** @test */
    public function admins_can_store_a_valid_category()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.category.store'), [
            'title' => 'Organic Oils',
            'status' => 'active',
            'is_parent' => 1,
        ]);

        $response->assertRedirect(route('admin.category.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'title' => 'Organic Oils',
            'slug' => 'organic-oils',
            'is_parent' => 1,
        ]);
    }

    /** @test */
    public function category_store_fails_validation_if_fields_are_missing()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.category.store'), [
            'title' => '', // Required
            'status' => 'invalid-status', // Should be active or inactive
        ]);

        $response->assertSessionHasErrors(['title', 'status']);
    }

    /** @test */
    public function admins_can_update_a_category()
    {
        $this->actingAs($this->admin);

        $category = Category::create([
            'title' => 'Herbal Remedies',
            'slug' => 'herbal-remedies',
            'status' => 'active',
        ]);

        $response = $this->put(route('admin.category.update', $category->id), [
            'title' => 'Herbal Remedies Updated',
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('admin.category.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'title' => 'Herbal Remedies Updated',
            'status' => 'inactive',
        ]);
    }

    /** @test */
    public function admins_can_delete_a_category()
    {
        $this->actingAs($this->admin);

        $category = Category::create([
            'title' => 'Herbal Remedies',
            'slug' => 'herbal-remedies',
            'status' => 'active',
        ]);

        $response = $this->delete(route('admin.category.destroy', $category->id));
        $response->assertRedirect(route('admin.category.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', [
            'id' => $category->id,
        ]);
    }

    /** @test */
    public function admin_can_fetch_child_categories_via_ajax()
    {
        $this->actingAs($this->admin);

        $parent = Category::create([
            'title' => 'Parent',
            'slug' => 'parent',
            'is_parent' => 1,
            'status' => 'active',
        ]);

        $child = Category::create([
            'title' => 'Child',
            'slug' => 'child',
            'is_parent' => 0,
            'parent_id' => $parent->id,
            'status' => 'active',
        ]);

        $response = $this->post(route('admin.getChildByParent', $parent->id), [
            'id' => $parent->id,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'status' => true,
        ]);
    }
}
