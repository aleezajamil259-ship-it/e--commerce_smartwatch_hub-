@extends('layouts.header')
@section('title', 'Order Confirmed')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/img_bg_5.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>Order Placed!</h1>
							<h2>Thank you for shopping with SmartWatch Hub</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div id="fh5co-product">
		<div class="container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2">
					<div class="cart-summary" style="margin-bottom: 30px;">
						<p class="text-success" style="font-size: 16px; margin-bottom: 20px;">
							<i class="icon-check"></i> Your order <strong>{{ $order->order_number }}</strong> has been received and is now being processed.
						</p>

						<h3>Order Details</h3>
						<p><strong>Customer:</strong> {{ $order->customer_name }}</p>
						<p><strong>Email:</strong> {{ $order->customer_email }}</p>
						<p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
						<p>
							<strong>Shipping to:</strong><br>
							{{ $order->shipping_address }}<br>
							{{ $order->shipping_city }}, {{ $order->shipping_postcode }}<br>
							{{ $order->shipping_country }}
						</p>
						@if ($order->notes)
							<p><strong>Notes:</strong> {{ $order->notes }}</p>
						@endif

						<hr>

						<h4>Items Ordered</h4>
						@foreach ($order->items as $item)
							<p class="cart-summary-row">
								<span>{{ $item->product_name }} x{{ $item->quantity }}</span>
								<strong>£{{ number_format($item->subtotal, 2) }}</strong>
							</p>
						@endforeach

						<p class="cart-summary-total">
							<span>Total</span>
							<strong>£{{ number_format($order->total, 2) }}</strong>
						</p>

						<p><strong>Payment Method:</strong> {{ $order->payment_method_label }}</p>
						<p><strong>Status:</strong> {{ $order->status_label }}</p>
					</div>

					<div class="text-center">
						<a href="{{ route('shop') }}" class="btn btn-primary btn-lg">Continue Shopping</a>
						<a href="{{ route('home') }}" class="btn btn-outline btn-lg">Back to Home</a>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('styles')
<style>
    .cart-summary {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 4px;
        padding: 25px;
    }
    .cart-summary-row, .cart-summary-total {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px solid #eee;
    }
    .cart-summary-total {
        font-size: 18px;
        border-bottom: none;
        margin-top: 10px;
    }
</style>
@endpush
