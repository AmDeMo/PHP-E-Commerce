<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_with_validated_image_upload(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Studio Lamp',
            'description' => 'Warm LED desk light.',
            'price' => '49.99',
            'stock' => 12,
            'is_active' => '1',
            'images' => [UploadedFile::fake()->image('lamp.jpg', 400, 400)],
        ]);

        $response->assertRedirect('/admin/products');

        $product = Product::where('name', 'Studio Lamp')->firstOrFail();
        $this->assertCount(1, $product->images);
        Storage::disk('public')->assertExists($product->images->first()->path);
    }

    public function test_admin_product_creation_requires_valid_fields_and_rejects_php_upload(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->from('/admin/products/create')->post('/admin/products', [
            'category_id' => $category->id,
            'name' => '',
            'price' => '-5',
            'stock' => -1,
            'images' => [UploadedFile::fake()->create('shell.php', 10, 'application/x-php')],
        ]);

        $response->assertRedirect('/admin/products/create')
            ->assertSessionHasErrors(['name', 'price', 'stock', 'images.0']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_update_and_delete_product(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Old Name', 'price' => '25.00', 'stock' => 5]);

        $this->actingAs($admin)->put("/admin/products/{$product->id}", [
            'category_id' => $product->category_id,
            'name' => 'Updated Name',
            'description' => 'Updated description',
            'price' => '30.00',
            'stock' => 8,
            'is_active' => '1',
        ])->assertRedirect("/admin/products/{$product->id}/edit");

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Name', 'stock' => 8]);

        $this->actingAs($admin)->delete("/admin/products/{$product->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_create_inactive_product_and_duplicate_category_slug_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'T-Shirts', 'slug' => 't-shirts']);

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Draft Shirt',
            'price' => '19.99',
            'stock' => 5,
        ])->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', ['name' => 'Draft Shirt', 'is_active' => false]);

        $this->actingAs($admin)->from('/admin/categories')->post('/admin/categories', [
            'name' => 'T Shirts',
        ])->assertRedirect('/admin/categories')->assertSessionHasErrors('name');
    }
}
