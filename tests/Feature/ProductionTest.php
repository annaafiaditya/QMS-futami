<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Production;

class ProductionTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_can_be_created()
    {
        $p = Production::create(['name' => 'Line A', 'description' => 'Test']);
        $this->assertDatabaseHas('productions', ['name' => 'Line A']);
    }
}
