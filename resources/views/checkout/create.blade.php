@extends('layouts.header')
@section('title', 'Checkout')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/img_bg_5.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>Checkout</h1>
							<h2>Enter your details to complete your order</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div id="fh5co-contact">
		<div class="container">
			<div class="row animate-box">
				<div class="col-md-7">
					<h3>Shipping Details</h3>
					<form action="{{ route('checkout.store') }}" method="POST">
						@csrf
						<div class="row form-group">
							<div class="col-md-6">
								<input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="First name" value="{{ old('first_name') }}" required>
								@error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
							<div class="col-md-6">
								<input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last name" value="{{ old('last_name') }}" required>
								@error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-6">
								<input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}" required>
								@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
							<div class="col-md-6">
								<input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Phone number" value="{{ old('phone') }}" required>
								@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<input type="text" name="address" class="form-control @error('address') is-invalid @enderror" placeholder="Street address" value="{{ old('address') }}" required>
								@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-4">
								<input type="text" name="city" class="form-control @error('city') is-invalid @enderror" placeholder="City" value="{{ old('city') }}" required>
								@error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
							<div class="col-md-4">
								<input type="text" name="postcode" class="form-control @error('postcode') is-invalid @enderror" placeholder="Postcode" value="{{ old('postcode') }}" required>
								@error('postcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
							<div class="col-md-4">
								<input type="text" name="country" class="form-control @error('country') is-invalid @enderror" placeholder="Country" value="{{ old('country', 'United Kingdom') }}" required>
								@error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Order notes (optional)">{{ old('notes') }}</textarea>
								@error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="form-group">
							<h4 style="margin-bottom: 15px;">Payment Method</h4>
							<div class="payment-methods">
								<label class="payment-option payment-option-active">
									<input type="radio" name="payment_method" value="cash_on_delivery" {{ old('payment_method', 'cash_on_delivery') === 'cash_on_delivery' ? 'checked' : '' }}>
									<span class="payment-option-body">
										<strong>Cash on Delivery</strong>
										<small>Pay with cash when your order arrives</small>
									</span>
								</label>
							</div>
							@error('payment_method')<div class="text-danger" style="margin-top: 8px;">{{ $message }}</div>@enderror
						</div>

						<div class="form-group">
							<button type="submit" class="btn btn-primary btn-lg">Place Order</button>
							<a href="{{ route('cart.index') }}" class="btn btn-outline btn-lg">Back to Cart</a>
						</div>
					</form>
				</div>

				<div class="col-md-5">
					<div class="cart-summary">
						<h3>Order Summary</h3>
						@foreach ($cartItems as $item)
							<p class="cart-summary-row">
								<span>{{ $item['product']->name }} x{{ $item['quantity'] }}</span>
								<strong>£{{ number_format($item['subtotal'], 2) }}</strong>
							</p>
						@endforeach
						<p class="cart-summary-total">
							<span>Total</span>
							<strong>£{{ number_format($cartTotal, 2) }}</strong>
						</p>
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
    .cart-summary h3 { margin-top: 0; }
    .cart-summary-row, .cart-summary-total {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        font-size: 14px;
    }
    .cart-summary-total {
        font-size: 18px;
        border-bottom: none;
        margin-top: 10px;
    }
    .payment-methods {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .payment-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border: 2px solid #eee;
        border-radius: 6px;
        padding: 14px 16px;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        margin: 0;
    }
    .payment-option input[type="radio"] {
        margin-right: 12px;
        flex-shrink: 0;
    }
    .payment-option-body {
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .payment-option-body strong {
        font-size: 15px;
        color: #333;
    }
    .payment-option-body small {
        color: #777;
        margin-top: 2px;
    }
    .payment-option-active:has(input:checked) {
        border-color: #d1c286;
        background: #fdfcf8;
    }
</style>
@endpush
