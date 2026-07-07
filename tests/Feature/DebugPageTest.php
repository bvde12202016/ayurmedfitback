<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DebugPageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function debug_register_page()
    {
        $this->withoutExceptionHandling();
        $response = $this->get(route('register'));
        $response->assertStatus(200);
    }
}
