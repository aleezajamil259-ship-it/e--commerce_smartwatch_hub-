<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'cart';

    public function all(): array
    {
        return Session::get($this->sessionKey, []);
    }

    public function count(): int
    {
        return (int) array_sum($this->all());
    }

    public function items(): Collection
    {
        $cart = $this->all();

        if ($cart === []) {
            return collect();
        }

        $products = Product::query()
            ->with('category')
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->map(function (int $quantity, int $productId) use ($products) {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    public function total(): float
    {
        return (float) $this->items()->sum('subtotal');
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = $this->all();
        $current = $cart[$product->id] ?? 0;
        $newQuantity = min($current + $quantity, $product->stock);

        if ($newQuantity <= 0) {
            return;
        }

        $cart[$product->id] = $newQuantity;
        Session::put($this->sessionKey, $cart);
    }

    public function update(Product $product, int $quantity): void
    {
        $cart = $this->all();

        if ($quantity <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($quantity, $product->stock);
        }

        Session::put($this->sessionKey, $cart);
    }

    public function remove(Product $product): void
    {
        $cart = $this->all();
        unset($cart[$product->id]);
        Session::put($this->sessionKey, $cart);
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
    }

    public function syncInvalidItems(): void
    {
        $cart = $this->all();

        if ($cart === []) {
            return;
        }

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product || $product->stock <= 0) {
                unset($cart[$productId]);

                continue;
            }

            $cart[$productId] = min($quantity, $product->stock);
        }

        Session::put($this->sessionKey, $cart);
    }
}
