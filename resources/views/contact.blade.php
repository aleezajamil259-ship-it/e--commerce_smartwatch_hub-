@extends('layouts.header')
@section('title', 'Contact')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/img_bg_4.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>Contact Us</h1>
							<h2>We'd love to hear from you — get in touch with our team</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div id="fh5co-contact">
		<div class="container">
			<div class="row contact-page-row">
				<div class="col-md-5 col-sm-12 animate-box">
					<div class="fh5co-contact-info">
						<h3>Contact Information</h3>
						<ul>
							<li class="address">
								SmartWatch Hub<br>
								Hatfield Business Park<br>
								Hatfield, Hertfordshire AL10 9AB<br>
								United Kingdom
							</li>
							<li class="phone"><a href="tel:+441707284000">+44 (0) 1707 284 000</a></li>
							<li class="email"><a href="mailto:support@smartwatchhub.co.uk">support@smartwatchhub.co.uk</a></li>
							<li class="url"><a href="{{ route('shop') }}">www.smartwatchhub.co.uk</a></li>
						</ul>
						<div class="contact-info-extra">
							<div class="support-hours">
								<strong>Customer Support Hours</strong>
								<p><span>Monday – Friday:</span> 9:00 AM – 6:00 PM</p>
								<p><span>Saturday:</span> 10:00 AM – 4:00 PM</p>
								<p><span>Sunday:</span> Closed</p>
							</div>
							<p>
								For product enquiries, orders, returns, or help using our AI shopping assistant,
								please fill in the form and our team will get back to you within 24 hours.
							</p>
						</div>
					</div>
				</div>
				<div class="col-md-7 col-sm-12 animate-box">
					<div class="contact-form-wrap">
						<h3>Get In Touch</h3>
						<form action="{{ route('contact.store') }}" method="POST">
							@csrf
						<div class="row form-group">
							<div class="col-md-6">
								<input type="text" name="first_name" id="fname" class="form-control @error('first_name') is-invalid @enderror" placeholder="First name" value="{{ old('first_name') }}" required>
								@error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
							<div class="col-md-6">
								<input type="text" name="last_name" id="lname" class="form-control @error('last_name') is-invalid @enderror" placeholder="Last name" value="{{ old('last_name') }}" required>
								@error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}" required>
								@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Phone number (optional)" value="{{ old('phone') }}">
								@error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Subject" value="{{ old('subject') }}" required>
								@error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12">
								<textarea name="message" id="message" cols="30" rows="10" class="form-control @error('message') is-invalid @enderror" placeholder="How can we help you?" required>{{ old('message') }}</textarea>
								@error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
							</div>
						</div>
						<div class="form-group">
							<input type="submit" value="Send Message" class="btn btn-primary">
						</div>
					</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@push('styles')
<style>
	.contact-page-row {
		display: flex;
		flex-wrap: wrap;
	}
	.contact-page-row > [class*="col-"] {
		float: none;
	}
	.fh5co-contact-info {
		padding-right: 30px;
		margin-bottom: 30px;
	}
	.contact-info-extra {
		margin-top: 10px;
	}
	.contact-info-extra p {
		line-height: 1.8;
		margin-bottom: 18px;
		color: #555;
	}
	.support-hours {
		margin-bottom: 18px;
		color: #555;
		font-family: inherit;
	}
	.support-hours strong {
		display: block;
		margin-bottom: 5px;
	}
	.support-hours p {
		margin: 0;
		font-family: inherit;
		font-size: inherit;
		line-height: 1.8;
	}
	.support-hours p span {
		font: inherit;
	}
	.contact-form-wrap {
		padding-left: 15px;
	}
	.contact-form-wrap h3 {
		margin-top: 0;
		margin-bottom: 25px;
	}
	.contact-form-wrap .form-group {
		margin-bottom: 20px;
	}
	@media screen and (max-width: 991px) {
		.fh5co-contact-info {
			padding-right: 0;
			margin-bottom: 40px;
		}
		.contact-form-wrap {
			padding-left: 0;
		}
	}
</style>
@endpush
