<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /** @param array{shipping_name: string, shipping_address: string, shipping_phone: string, promo_code?: ?string} $shipping */
    public function placeOrder(User $user, array $shipping, CartService $cart): Order
    {
        $rawCart = $cart->raw();
        if ($rawCart === []) {
            throw new \RuntimeException('Your cart is empty.');
        }

        $promo = null;
        $rawCode = strtoupper(trim((string) ($shipping['promo_code'] ?? '')));
        if ($rawCode !== '') {
            $promo = PromoCode::where('code', $rawCode)->first();
            if (! $promo instanceof PromoCode || ! $promo->isValid()) {
                throw new \RuntimeException('Invalid or expired promo code.');
            }
        }

        return DB::transaction(function () use ($user, $shipping, $rawCart, $cart, $promo): Order {
            $subtotalCents = 0;
            $lineItems = [];

            foreach ($rawCart as $productId => $qty) {
                $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();

                if (! $product->is_active || $product->stock < $qty) {
                    throw new \RuntimeException("Insufficient stock for {$product->name}.");
                }

                $unitCents = (int) round(((float) $product->price) * 100);
                $subtotalCents += $unitCents * $qty;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $product->price,
                ];
            }

            $discountCents = $promo
                ? (int) round($subtotalCents * ($promo->discount_percent / 100))
                : 0;
            $totalCents = max(0, $subtotalCents - $discountCents);

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'promo_code' => $promo?->code,
                'discount' => number_format($discountCents / 100, 2, '.', ''),
                'total' => number_format($totalCents / 100, 2, '.', ''),
                'shipping_name' => $shipping['shipping_name'],
                'shipping_address' => $shipping['shipping_address'],
                'shipping_phone' => $shipping['shipping_phone'],
            ]);

            foreach ($lineItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            $cart->clear();

            return $order;
        });
    }

    public function updateStatus(Order $order, string $newStatus): void
    {
        if ($order->status === $newStatus) {
            return;
        }

        DB::transaction(function () use ($order, $newStatus): void {
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedOrder->status;

            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                foreach ($lockedOrder->items as $item) {
                    if (! $item instanceof OrderItem) {
                        continue;
                    }
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                    if ($product instanceof Product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
            } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                foreach ($lockedOrder->items as $item) {
                    if (! $item instanceof OrderItem) {
                        continue;
                    }
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                    if ($product->stock < $item->quantity) {
                        throw new \RuntimeException("Insufficient stock to reopen order #{$lockedOrder->id} for {$product->name}.");
                    }
                    $product->decrement('stock', $item->quantity);
                }
            }

            $lockedOrder->update(['status' => $newStatus]);
        });
    }
}
