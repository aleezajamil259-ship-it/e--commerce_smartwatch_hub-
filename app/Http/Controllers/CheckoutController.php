<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function create(): View|RedirectResponse
    {
        $this->cart->syncInvalidItems();
        $cartItems = $this->cart->items();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty. Add products before checkout.');
        }

        return view('checkout.create', [
            'cartItems' => $cartItems,
            'cartTotal' => $this->cart->total(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $this->cart->syncInvalidItems();
        $cartItems = $this->cart->items();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $data = $request->validated();

        try {
            $order = DB::transaction(function () use ($data, $cartItems) {
                $customer = Customer::query()->updateOrCreate(
                    ['email' => $data['email']],
                    [
                        'first_name' => $data['first_name'],
                        'last_name' => $data['last_name'],
                        'phone' => $data['phone'],
                        'address' => $data['address'],
                        'city' => $data['city'],
                        'postcode' => $data['postcode'],
                        'country' => $data['country'],
                    ]
                );

                $subtotal = (float) $cartItems->sum('subtotal');

                $order = Order::create([
                    'customer_id' => $customer->id,
                    'order_number' => Order::generateOrderNumber(),
                    'status' => 'pending',
                    'payment_method' => $data['payment_method'],
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                    'customer_name' => $customer->full_name,
                    'customer_email' => $customer->email,
                    'customer_phone' => $customer->phone,
                    'shipping_address' => $data['address'],
                    'shipping_city' => $data['city'],
                    'shipping_postcode' => $data['postcode'],
                    'shipping_country' => $data['country'],
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($cartItems as $item) {
                    $product = $item['product'];

                    if ($product->stock < $item['quantity']) {
                        throw new \RuntimeException(
                            'Not enough stock for "'.$product->name.'". Only '.$product->stock.' available.'
                        );
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return redirect()
                ->route('checkout.create')
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $this->cart->clear();

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Your order has been placed successfully.');
    }

    public function success(Order $order): View
    {
        $order->load(['items.product', 'customer']);

        return view('checkout.success', compact('order'));
    }
}
