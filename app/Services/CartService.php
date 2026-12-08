<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart';

    /** @return array<int, int> */
    public function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = $this->raw();
        $newQty = ($cart[$product->id] ?? 0) + max(1, $quantity);

        if ($newQty > $product->stock) {
            throw new \RuntimeException("Only {$product->stock} unit(s) of {$product->name} available.");
        }

        $cart[$product->id] = $newQty;
        session([self::SESSION_KEY => $cart]);
    }

    public function update(Product $product, int $quantity): void
    {
        $cart = $this->raw();

        if (! $product->is_active || $quantity <= 0) {
            unset($cart[$product->id]);
            session([self::SESSION_KEY => $cart]);

            return;
        }

        if ($quantity > $product->stock) {
            throw new \RuntimeException("Only {$product->stock} unit(s) of {$product->name} available.");
        }

        $cart[$product->id] = $quantity;
        session([self::SESSION_KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return (int) $this->items()->sum('quantity');
    }

    /** @return Collection<int, array{product: Product, quantity: int, subtotal: string}> */
    public function items(): Collection
    {
        $cart = $this->raw();
        if ($cart === []) {
            return collect();
        }

        $products = Product::with('primaryImage')
            ->where('is_active', true)
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $rows = collect();
        $cleaned = [];

        foreach ($cart as $productId => $qty) {
            $product = $products->get($productId);
            if (! $product instanceof Product || $qty <= 0) {
                continue;
            }
            $cleaned[(int) $productId] = (int) $qty;
            $cents = (int) round(((float) $product->price) * 100) * (int) $qty;
            $rows->push([
                'product' => $product,
                'quantity' => (int) $qty,
                'subtotal' => number_format($cents / 100, 2, '.', ''),
            ]);
        }

        if ($cleaned !== $cart) {
            session([self::SESSION_KEY => $cleaned]);
        }

        return $rows;
    }

    public function total(): string
    {
        $totalCents = $this->items()->sum(function (array $item): int {
            return (int) round(((float) $item['product']->price) * 100) * $item['quantity'];
        });

        return number_format($totalCents / 100, 2, '.', '');
    }
}
