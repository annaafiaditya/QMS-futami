<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_production_create()
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get('/productions/create');
        $response->assertStatus(403);
    }

    public function test_non_admin_cannot_post_production()
    {
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->post('/productions', ['name' => 'X']);
        $response->assertStatus(403);
    }
}
