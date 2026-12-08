<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_active_products_only(): void
    {
        $visible = Product::factory()->create(['name' => 'Studio Headphones']);
        $hidden = Product::factory()->inactive()->create(['name' => 'Hidden Prototype']);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee($visible->name)
            ->assertDontSee($hidden->name);
    }

    public function test_catalog_can_filter_by_category_and_search(): void
    {
        $electronics = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);
        $clothing = Category::factory()->create(['name' => 'Clothing', 'slug' => 'clothing']);

        Product::factory()->create(['category_id' => $electronics->id, 'name' => 'USB Microphone']);
        Product::factory()->create(['category_id' => $clothing->id, 'name' => 'Cotton Scarf']);

        $this->get('/?category=electronics')
            ->assertStatus(200)
            ->assertSee('USB Microphone')
            ->assertDontSee('Cotton Scarf');

        $this->get('/?search=Scarf')
            ->assertStatus(200)
            ->assertSee('Cotton Scarf')
            ->assertDontSee('USB Microphone');
    }

    public function test_search_sql_injection_payload_does_not_leak_inactive_products(): void
    {
        $hidden = Product::factory()->inactive()->create(['name' => 'Secret Item']);

        $response = $this->get("/?search=' OR 1=1 --");

        $response->assertStatus(200)
            ->assertDontSee($hidden->name);
    }

    public function test_product_name_xss_payload_is_escaped_on_output(): void
    {
        Product::factory()->create(['name' => '<script>alert(1)</script>']);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
