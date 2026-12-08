<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@store.test']);
        $admin->fill(['name' => 'Store Admin', 'password' => 'password']);
        $admin->role = 'admin';
        $admin->save();

        $customer = User::firstOrNew(['email' => 'customer@store.test']);
        $customer->fill(['name' => 'Demo Customer', 'password' => 'password']);
        $customer->role = 'customer';
        $customer->save();

        $catalog = [
            'Electronics' => [
                ['Wireless Headphones', 79.99, 15, 'Bluetooth over-ear headphones with noise isolation.'],
                ['Mechanical Keyboard', 99.50, 12, 'Compact 75% backlit mechanical keyboard.'],
                ['USB-C Hub 7-in-1', 34.00, 25, 'HDMI 4K, PD charging, and SD card reader.'],
                ['Wireless Mouse', 29.99, 32, 'Ergonomic wireless optical mouse with adjustable DPI.'],
                ['Portable Power Bank 20000mAh', 39.50, 22, 'High-capacity aluminum battery pack with fast USB charging.'],
                ['Portable Bluetooth Speaker', 64.99, 18, '360-degree smart wireless speaker with rich bass.'],
                ['HD Webcam 720p', 42.00, 14, 'Plug-and-play USB desktop webcam with built-in microphone.'],
                ['Portable SSD 1TB', 89.00, 16, 'High-speed solid-state drive for backups and media.'],
                ['Smartwatch Sport Edition', 129.99, 9, 'Fitness tracking smartwatch with heart-rate monitor and notifications.'],
                ['Minimalist LED Desk Lamp', 36.00, 19, 'Flexible gooseneck desk lamp for focused study and workspaces.'],
            ],
            'Clothing' => [
                ['Classic Cotton Hoodie', 45.00, 20, 'Heavyweight fleece pullover hoodie.'],
                ['Essential T-Shirt', 19.99, 40, '100% combed cotton crewneck tee.'],
                ['Classic Denim Jacket', 68.00, 14, 'Timeless medium-wash cotton denim trucker jacket.'],
                ['Slim Fit Chino Trousers', 49.50, 24, 'Breathable stretch-cotton chinos for everyday smart casual wear.'],
                ['Crewneck Knit Sweater', 54.00, 17, 'Soft textured knit pullover sweater for cool evenings.'],
                ['Athletic Running Sneakers', 84.99, 15, 'Lightweight cushioned running shoes with breathable mesh upper.'],
                ['Classic Oxford Shirt', 44.00, 21, 'Tailored long-sleeve cotton button-down shirt.'],
                ['Ribbed Winter Beanie', 18.50, 35, 'Warm soft-knit cuffless winter beanie.'],
                ['Straight Leg Denim Jeans', 59.00, 26, 'Durable everyday straight-leg mid-wash jeans.'],
            ],
            'Accessories' => [
                ['Minimalist Backpack', 58.00, 10, 'Water-resistant 16-inch laptop backpack.'],
                ['Stainless Water Bottle', 24.50, 30, 'Double-wall insulated 750ml bottle.'],
                ['Bifold Leather Wallet', 35.00, 28, 'Slim full-grain leather bifold wallet with coin pocket.'],
                ['Polarized Classic Sunglasses', 32.00, 23, 'UV400 polarized sunglasses with lightweight metal frame.'],
                ['Heavyweight Canvas Tote Bag', 26.00, 34, 'Sturdy two-tone canvas everyday tote with outer pocket.'],
                ['Laptop Messenger Bag', 48.00, 12, 'Padded 15.6-inch shoulder bag for laptops and accessories.'],
                ['Analog Leather Wristwatch', 74.00, 11, 'Minimalist quartz watch with brushed bezel and leather strap.'],
                ['Cotton Baseball Cap', 21.00, 38, 'Structured 6-panel cotton cap with curved brim.'],
            ],
        ];

        foreach ($catalog as $catName => $items) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                ['name' => $catName]
            );

            foreach ($items as [$name, $price, $stock, $desc]) {
                $slug = Str::slug($name);

                $product = Product::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $desc,
                        'price' => $price,
                        'stock' => $stock,
                        'is_active' => true,
                    ]
                );

                $this->seedProductImage($product, $slug);
            }
        }

        $sampleReviews = [
            'wireless-headphones' => [5, 'Great battery life and comfortable ear cushions.'],
            'mechanical-keyboard' => [5, 'Crisp tactile switches and clean compact layout.'],
            'classic-cotton-hoodie' => [4, 'Warm heavyweight fabric and nice fit.'],
        ];

        foreach ($sampleReviews as $productSlug => [$rating, $comment]) {
            $product = Product::where('slug', $productSlug)->first();
            if ($product instanceof Product) {
                Review::updateOrCreate(
                    ['user_id' => $customer->id, 'product_id' => $product->id],
                    ['rating' => $rating, 'comment' => $comment]
                );
            }
        }

        PromoCode::firstOrCreate(
            ['code' => 'WELCOME10'],
            ['discount_percent' => 10, 'is_active' => true]
        );
        PromoCode::firstOrCreate(
            ['code' => 'SAVE20'],
            ['discount_percent' => 20, 'is_active' => true]
        );
    }

    private function seedProductImage(Product $product, string $slug): void
    {
        $sourcePath = database_path("seeders/assets/products/{$slug}.jpg");
        if (! file_exists($sourcePath)) {
            return;
        }

        $storagePath = "products/{$slug}.jpg";
        if (! Storage::disk('public')->exists($storagePath)) {
            $contents = file_get_contents($sourcePath);
            if ($contents !== false) {
                Storage::disk('public')->put($storagePath, $contents);
            }
        }

        if (! $product->images()->where('path', $storagePath)->exists()) {
            $product->images()->create([
                'path' => $storagePath,
                'is_primary' => ! $product->images()->where('is_primary', true)->exists(),
            ]);
        }
    }
}
