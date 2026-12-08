<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_add_to_cart_returns_json_with_live_count(): void
    {
        $product = Product::factory()->create(['stock' => 5, 'price' => '25.00']);

        $response = $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'cart_count' => 2,
            ]);
    }

    public function test_ajax_add_to_cart_rejects_quantity_exceeding_stock(): void
    {
        $product = Product::factory()->create(['stock' => 1]);

        $this->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 4,
        ])->assertStatus(422)
            ->assertJson(['ok' => false]);
    }

    public function test_buyer_checkout_creates_order_with_promo_and_decrements_stock(): void
    {
        $buyer = User::factory()->create();
        $product = Product::factory()->create(['price' => '50.00', 'stock' => 5]);
        PromoCode::create(['code' => 'WELCOME10', 'discount_percent' => 10, 'is_active' => true]);

        $this->actingAs($buyer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertStatus(200);

        $response = $this->actingAs($buyer)->post('/checkout', [
            'shipping_name' => 'Jane Buyer',
            'shipping_address' => '45 Market Street',
            'shipping_phone' => '555-0199',
            'promo_code' => 'welcome10',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect("/orders/{$order->id}");

        $this->assertSame('WELCOME10', $order->promo_code);
        $this->assertSame('10.00', $order->discount);
        $this->assertSame('90.00', $order->total);
        $this->assertSame(3, Product::findOrFail($product->id)->stock);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => '50.00',
        ]);
    }

    public function test_buyer_can_submit_product_review(): void
    {
        $buyer = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($buyer)
            ->from("/products/{$product->slug}")
            ->post("/products/{$product->slug}/reviews", [
                'rating' => 5,
                'comment' => 'Solid build quality!',
            ])
            ->assertRedirect("/products/{$product->slug}");

        $this->assertDatabaseHas('reviews', [
            'user_id' => $buyer->id,
            'product_id' => $product->id,
            'rating' => 5,
            'comment' => 'Solid build quality!',
        ]);
    }

    public function test_cancelling_order_restores_stock_and_inactive_product_is_pruned_from_cart(): void
    {
        $admin = User::factory()->admin()->create();
        $buyer = User::factory()->create();
        $product = Product::factory()->create(['price' => '40.00', 'stock' => 6]);

        $this->actingAs($buyer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertStatus(200);

        $this->actingAs($buyer)->post('/checkout', [
            'shipping_name' => 'Buyer',
            'shipping_address' => '10 Oak Ave',
            'shipping_phone' => '555-0101',
        ])->assertRedirect();

        $this->assertSame(4, Product::findOrFail($product->id)->stock);

        $order = Order::firstOrFail();
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}", [
            'status' => 'cancelled',
        ])->assertRedirect();

        $this->assertSame('cancelled', Order::findOrFail($order->id)->status);
        $this->assertSame(6, Product::findOrFail($product->id)->stock);

        // Inactive item added earlier should disappear from cart count cleanly
        $this->actingAs($buyer)->postJson('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(200)->assertJson(['cart_count' => 1]);

        $product->update(['is_active' => false]);
        $this->actingAs($buyer)->get('/cart')->assertStatus(200)->assertSee('Your cart is empty');
    }
}
