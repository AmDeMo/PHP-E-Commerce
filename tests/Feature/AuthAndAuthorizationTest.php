<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_hashed_password_and_cannot_spoof_admin_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alice Buyer',
            'email' => 'alice@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/buyer');

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertNotSame('secret1234', $user->password);
        $this->assertTrue(Hash::check('secret1234', $user->password));
    }

    public function test_duplicate_email_registration_fails_validation(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Duplicate',
            'email' => 'taken@example.com',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $response->assertRedirect('/register')
            ->assertSessionHasErrors('email');
    }

    public function test_guest_is_redirected_from_buyer_and_admin_routes(): void
    {
        $this->get('/buyer')->assertRedirect('/login');
        $this->get('/checkout')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get('/admin')
            ->assertStatus(403);

        $this->actingAs($customer)
            ->get('/admin/products')
            ->assertStatus(403);
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $order = Order::create([
            'user_id' => $owner->id,
            'status' => 'pending',
            'promo_code' => null,
            'discount' => '0.00',
            'total' => '50.00',
            'shipping_name' => 'Owner',
            'shipping_address' => '123 Main St',
            'shipping_phone' => '555-0100',
        ]);

        $this->actingAs($other)
            ->get("/orders/{$order->id}")
            ->assertStatus(403);

        $this->actingAs($owner)
            ->get("/orders/{$order->id}")
            ->assertStatus(200);
    }

    public function test_admin_can_access_dashboard_and_sales_json(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertStatus(200);
        $this->actingAs($admin)
            ->getJson('/admin/sales-data')
            ->assertStatus(200)
            ->assertJsonStructure(['labels', 'revenues', 'counts']);
    }
}
