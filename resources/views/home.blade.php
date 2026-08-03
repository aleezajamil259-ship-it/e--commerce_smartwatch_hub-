@extends('layouts.header')
@section('title' , 'Home Page')

@section('content')

<aside id="fh5co-hero" class="js-fullheight">
		<div class="flexslider js-fullheight">
			<ul class="slides">
				@forelse ($sliders as $slider)
					<li style="background-image: url({{ $slider->image_url }});">
						@if ($loop->first)
							<div class="overlay-gradient"></div>
						@endif
						<div class="container">
							<div class="col-md-6 col-md-offset-3 col-md-pull-3 js-fullheight slider-text">
								<div class="slider-text-inner">
									<div class="desc">
										@if ($slider->price_label)
											<span class="price">{{ $slider->price_label }}</span>
										@endif
										<h2>{{ $slider->title }}</h2>
										@if ($slider->description)
											<p>{{ $slider->description }}</p>
										@endif
										@if ($slider->button_text)
											<p>
												<a
													href="{{ $slider->button_link ? (str_starts_with($slider->button_link, 'http') ? $slider->button_link : url($slider->button_link)) : route('shop') }}"
													class="btn btn-primary btn-outline btn-lg"
												>{{ $slider->button_text }}</a>
											</p>
										@endif
									</div>
								</div>
							</div>
						</div>
					</li>
				@empty
					<li style="background-image: url({{ asset('images/img_bg_1.jpg') }});">
						<div class="overlay-gradient"></div>
						<div class="container">
							<div class="col-md-6 col-md-offset-3 col-md-pull-3 js-fullheight slider-text">
								<div class="slider-text-inner">
									<div class="desc">
										<span class="price">SmartWatch Hub</span>
										<h2>Discover Premium Watches</h2>
										<p>Add slides from the admin panel to showcase your latest collections.</p>
										<p><a href="{{ route('shop') }}" class="btn btn-primary btn-outline btn-lg">Shop Now</a></p>
									</div>
								</div>
							</div>
						</div>
					</li>
				@endforelse
		  	</ul>
	  	</div>
	</aside>

	<div id="fh5co-services" class="fh5co-bg-section">
		<div class="container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
					<span>Why SmartWatch Hub</span>
					<h2>Platform Features</h2>
					<p>A final year e-commerce project combining smartwatch retail with AI-powered customer support.</p>
				</div>
			</div>
			<div class="row swh-feature-grid">
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box swh-feature-card" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-chat"></i>
						</span>
						<h3>AI Product Assistant</h3>
						<p>An intelligent chatbot helps customers discover the right smartwatch, compare features, and get instant answers to product questions.</p>
						<p>
							<a href="#"
							   class="btn btn-primary btn-outline js-swh-chat-toggle"
							   aria-expanded="false"
							   aria-controls="swh-chatbot-panel">
								Try AI Assistant
							</a>
						</p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box swh-feature-card" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-shopping-cart"></i>
						</span>
						<h3>Smart Shopping</h3>
						<p>Browse watches by category, view detailed product pages, and explore a catalogue managed through a full Laravel admin panel.</p>
						<p><a href="{{ route('shop') }}" class="btn btn-primary btn-outline">Shop Now</a></p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box swh-feature-card" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-watch"></i>
						</span>
						<h3>Premium Collection</h3>
						<p>From everyday smartwatches to luxury models, curated products with homepage sliders and featured listings updated from the admin dashboard.</p>
						<p><a href="{{ route('about') }}" class="btn btn-primary btn-outline">About Project</a></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="fh5co-product">
		<div class="container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
					<span>Cool Stuff</span>
					<h2>Products.</h2>
					<p>Explore our handpicked selection of premium smartwatches.</p>
				</div>
			</div>
			@if ($products->isNotEmpty())
				<div class="row">
					@foreach ($products as $product)
						@include('partials.product-card', ['product' => $product])
					@endforeach
				</div>
			@else
				<div class="row">
					<div class="col-md-8 col-md-offset-2 text-center">
						<p class="text-muted">No products available yet. Add products from the admin panel.</p>
						<p><a href="{{ route('shop') }}" class="btn btn-primary btn-outline">Visit Shop</a></p>
					</div>
				</div>
			@endif
		</div>
	</div>
    @endsection
