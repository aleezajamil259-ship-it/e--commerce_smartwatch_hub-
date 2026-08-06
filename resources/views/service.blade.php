@extends('layouts.header')
@section('title', 'Services')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/img_bg_3.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>Services &amp; Capabilities</h1>
							<h2>Platform features built for a smarter shopping experience</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div id="fh5co-services" class="fh5co-bg-section">
		<div class="container">
			<div class="row">
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-chat"></i>
						</span>
						<h3>AI Product Assistant</h3>
						<p>
							An intelligent chatbot helps customers find the right smartwatch by answering
							questions, comparing products, and providing personalised recommendations
							powered by AI.
						</p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-shopping-cart"></i>
						</span>
						<h3>Online Shopping</h3>
						<p>
							Browse a curated catalogue of smartwatches with detailed product pages,
							pricing, stock availability, and category filtering — all managed through
							the backend admin panel.
						</p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-shop"></i>
						</span>
						<h3>Category Browsing</h3>
						<p>
							Products are organised into categories such as men's, women's, and luxury
							collections, making it easy for customers to find watches that match their
							preferences.
						</p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-watch"></i>
						</span>
						<h3>Product Discovery</h3>
						<p>
							The homepage showcases featured products and promotional sliders, giving
							customers a dynamic shopping experience with content updated directly
							from the admin dashboard.
						</p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-shield"></i>
						</span>
						<h3>Admin Management</h3>
						<p>
							A secure admin panel allows full control over products, categories,
							homepage sliders, and store content — demonstrating real-world
							e-commerce backend development.
						</p>
					</div>
				</div>
				<div class="col-md-4 col-sm-4 text-center">
					<div class="feature-center animate-box" data-animate-effect="fadeIn">
						<span class="icon">
							<i class="icon-mail"></i>
						</span>
						<h3>Customer Support</h3>
						<p>
							Customers can reach out through the contact page for enquiries about
							products, orders, or general support — alongside the AI assistant
							for instant help.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div id="fh5co-started">
		<div class="container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
					<h2>Try It Yourself</h2>
					<p>Browse the store, explore product categories, or learn more about the project.</p>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center">
					<a href="{{ route('shop') }}" class="btn btn-primary btn-lg" style="margin-right: 10px;">Visit Shop</a>
					<a href="{{ route('about') }}" class="btn btn-outline btn-lg">About the Project</a>
				</div>
			</div>
		</div>
	</div>
@endsection
