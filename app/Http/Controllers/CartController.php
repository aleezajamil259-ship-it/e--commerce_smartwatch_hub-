<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index(): View
    {
        $this->cart->syncInvalidItems();

        return view('cart.index', [
            'cartItems' => $this->cart->items(),
            'cartTotal' => $this->cart->total(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $quantity = max(1, (int) $request->input('quantity', 1));

        if ($product->stock <= 0) {
            return back()->with('error', 'This product is out of stock.');
        }

        $this->cart->add($product, $quantity);

        return back()->with('success', '"'.$product->name.'" added to your cart.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $quantity = (int) $request->input('quantity', 1);
        $this->cart->update($product, $quantity);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed from your cart.');
    }
}
