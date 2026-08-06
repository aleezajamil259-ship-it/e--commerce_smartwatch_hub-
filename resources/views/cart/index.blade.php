@extends('layouts.header')
@section('title', 'Shopping Cart')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/product-1.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>Shopping Cart</h1>
							<h2>{{ $cartItems->sum('quantity') }} {{ str()->plural('item', $cartItems->sum('quantity')) }} in your cart</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div id="fh5co-product">
		<div class="container">
			@if ($cartItems->isNotEmpty())
				<div class="row animate-box">
					<div class="col-md-12">
						<div class="table-responsive cart-table-wrap">
							<table class="table cart-table">
								<thead>
									<tr>
										<th>Product</th>
										<th>Price</th>
										<th>Quantity</th>
										<th>Subtotal</th>
										<th></th>
									</tr>
								</thead>
								<tbody>
									@foreach ($cartItems as $item)
										@php($product = $item['product'])
										<tr>
											<td>
												<div class="cart-product-cell">
													@if ($product->image)
														<img src="{{ $product->image_url }}" alt="{{ $product->name }}">
													@endif
													<div>
														<strong><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></strong>
														@if ($product->sku)
															<br><small class="text-muted">SKU: {{ $product->sku }}</small>
														@endif
													</div>
												</div>
											</td>
											<td>£{{ number_format($product->price, 2) }}</td>
											<td>
												<form action="{{ route('cart.update', $product) }}" method="POST" class="cart-qty-form">
													@csrf
													@method('PATCH')
													<input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $product->stock }}" class="form-control input-sm">
													<button type="submit" class="btn btn-default btn-sm">Update</button>
												</form>
											</td>
											<td>£{{ number_format($item['subtotal'], 2) }}</td>
											<td>
												<form action="{{ route('cart.destroy', $product) }}" method="POST" onsubmit="return confirm('Remove this item from cart?');">
													@csrf
													@method('DELETE')
													<button type="submit" class="btn btn-link text-danger">Remove</button>
												</form>
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<div class="row animate-box">
					<div class="col-md-6 col-md-offset-6">
						<div class="cart-summary">
							<h3>Order Summary</h3>
							<p class="cart-summary-row">
								<span>Subtotal</span>
								<strong>£{{ number_format($cartTotal, 2) }}</strong>
							</p>
							<p class="cart-summary-row">
								<span>Shipping</span>
								<strong>Calculated at checkout</strong>
							</p>
							<p class="cart-summary-total">
								<span>Total</span>
								<strong>£{{ number_format($cartTotal, 2) }}</strong>
							</p>
							<a href="{{ route('checkout.create') }}" class="btn btn-primary btn-block" style="margin-bottom: 10px;">Proceed to Checkout</a>
							<a href="{{ route('shop') }}" class="btn btn-outline btn-block">Continue Shopping</a>
						</div>
					</div>
				</div>
			@else
				<div class="row">
					<div class="col-md-8 col-md-offset-2 text-center animate-box">
						<p class="text-muted" style="margin-bottom: 20px;">Your cart is empty. Browse our smartwatch collection and add items to get started.</p>
						<a href="{{ route('shop') }}" class="btn btn-primary btn-lg">Start Shopping</a>
					</div>
				</div>
			@endif
		</div>
	</div>
@endsection

@push('styles')
<style>
    .cart-table-wrap {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 4px;
        padding: 10px;
    }
    .cart-table thead th {
        border-bottom: 2px solid #eee;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    }
    .cart-product-cell {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .cart-product-cell img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #eee;
    }
    .cart-qty-form {
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: 160px;
    }
    .cart-qty-form .form-control {
        width: 70px;
    }
    .cart-summary {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 4px;
        padding: 25px;
    }
    .cart-summary h3 {
        margin-top: 0;
        margin-bottom: 20px;
    }
    .cart-summary-row,
    .cart-summary-total {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .cart-summary-total {
        font-size: 18px;
        border-bottom: none;
        margin-top: 10px;
        margin-bottom: 20px;
    }
</style>
@endpush
