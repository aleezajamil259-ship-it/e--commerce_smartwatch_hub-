<!DOCTYPE HTML>
<html>
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Final Year Project</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="SmartWatch Hub - An Intelligent E-Commerce Platform with a Conversational AI Product Assistant. Final Year Project by Aleeza Jamil." />
	<meta name="keywords" content="AI chatbot, watch store, e-commerce, Laravel, OpenAI, final year project, BSc Computer Science" />
	<meta name="author" content="Aleeza Jamil - University of Hertfordshire" />

	<meta property="og:title" content=""/>
	<meta property="og:image" content=""/>
	<meta property="og:url" content=""/>
	<meta property="og:site_name" content=""/>
	<meta property="og:description" content=""/>
	<meta name="twitter:title" content="" />
	<meta name="twitter:image" content="" />
	<meta name="twitter:url" content="" />
	<meta name="twitter:card" content="" />

	<!-- <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet"> -->
	<!-- <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i" rel="stylesheet"> -->
	
	<!-- Animate.css -->
	<link rel="stylesheet" href="{{asset('css/animate.css')}}">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="{{asset('css/icomoon.css')}}">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="{{asset('css/bootstrap.css')}}">

	<!-- Flexslider  -->
	<link rel="stylesheet" href="{{asset('css/flexslider.css')}}">

	<!-- Owl Carousel  -->
	<link rel="stylesheet" href="{{asset('css/owl.carousel.min.css')}}">
	<link rel="stylesheet" href="{{asset('css/owl.theme.default.min.css')}}">

	
	<link rel="stylesheet" href="{{asset('css/style.css')}}">
	<link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">

	<script src="{{asset('js/modernizr-2.6.2.min.js')}}"></script>

	@stack('styles')

	<style>
		.cart-add-form {
			display: inline-block;
			margin: 0;
		}
		.product .inner .cart-add-form .icon {
			background: none;
			border: none;
			padding: 0;
			cursor: pointer;
			color: inherit;
			line-height: inherit;
		}
	</style>


	</head>
	<body>
		
	<div class="fh5co-loader"></div>
	
	<div id="page">
	<nav class="fh5co-nav" role="navigation">
		<div class="container">
			<div class="row">
				<div class="col-md-3 col-xs-2">
					<div id="fh5co-logo"><a href="{{ route('home') }}"> SmartWatch Hub</a></div>
				</div>
				<div class="col-md-6 col-xs-6 text-center menu-1">
					<ul>
							<li><a href="{{ route('home') }}">HOME</a></li>
								<li class="has-dropdown">
									<a href="{{ route('shop') }}">SHOP</a>
									<ul class="dropdown">
										<li><a href="{{ route('shop') }}">All Products</a></li>
										@foreach ($navCategories as $category)
											<li>
												<a href="{{ route('shop', ['category' => $category->slug]) }}">{{ $category->name }}</a>
											</li>
										@endforeach
									</ul>
						</li>	
						<li><a href="{{ route('about') }}">ABOUT</a></li>
						<li><a href="{{ route('service') }}">SERVICES</a></li>
						<li><a href="{{ route('contact')}}">CONTACT</a></li>
					</ul>
				</div>
				<div class="col-md-3 col-xs-4 text-right menu-2">
					<ul class="swh-header-tools">
						<li class="search hidden-xs">
							<form action="{{ route('shop') }}" method="GET" class="input-group">
								<input type="text" name="search" value="{{ request('search') }}" placeholder="Search watches..." aria-label="Search products">
								<span class="input-group-btn">
									<button class="btn btn-primary" type="submit"><i class="icon-search"></i></button>
								</span>
							</form>
						</li>
						<li class="shopping-cart swh-tool-icon">
							<a href="{{ route('cart.index') }}" class="cart" title="Shopping cart" aria-label="Shopping cart">
								<span><small>{{ $cartCount }}</small><i class="icon-shopping-cart"></i></span>
							</a>
						</li>
					</ul>
				</div>
			</div>
			
		</div>
	</nav>

    <div class="content">

		@if (session('success'))
			<div class="container" style="margin-top: 20px;">
				<div class="alert alert-success alert-dismissible" role="alert">
					<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					{{ session('success') }}
				</div>
			</div>
		@endif

		@if (session('error'))
			<div class="container" style="margin-top: 20px;">
				<div class="alert alert-danger alert-dismissible" role="alert">
					<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
					{{ session('error') }}
				</div>
			</div>
		@endif

		@yield('content')

	</div>






    <footer id="fh5co-footer" role="contentinfo">
		<div class="container">
			<div class="row row-pb-md">
				<div class="col-md-4 fh5co-widget">
					<h3>SmartWatch Hub</h3>
					<p>An intelligent AI-powered watch store by Aleeza Jamil. BSc Computer Science (6WCM0029) · University of Hertfordshire · Final Year Project.</p>
				</div>
				<div class="col-md-2 col-sm-4 col-xs-6 col-md-push-1">
					<ul class="fh5co-footer-links">
						<li><a href="{{ route('home') }}">Home</a></li>
						<li><a href="{{ route('shop') }}">Shop</a></li>
						<li><a href="{{ route('about') }}">About</a></li>
						<li><a href="{{ route('service') }}">Services</a></li>
						<li><a href="{{ route('contact') }}">Contact</a></li>
					</ul>
				</div>

				<div class="col-md-2 col-sm-4 col-xs-6 col-md-push-1">
					<ul class="fh5co-footer-links">
						<li><a href="{{ route('shop') }}">All Products</a></li>
						@foreach ($navCategories as $category)
							<li><a href="{{ route('shop', ['category' => $category->slug]) }}">{{ $category->name }}</a></li>
						@endforeach
					</ul>
				</div>
			</div>

			<div class="row copyright">
				<div class="col-md-12 text-center">
					<p>
						<small class="block">&copy; {{ date('Y') }} Aleeza Jamil · University of Hertfordshire. All Rights Reserved.</small>
						<small class="block">BSc Computer Science (6WCM0029) · Final Year Project</small>
					</p>
				</div>
			</div>

		</div>
	</footer>
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	<!-- jQuery -->
	<script src="{{asset('js/jquery.min.js')}}"></script>
	<!-- jQuery Easing -->
	<script src="{{asset('js/jquery.easing.1.3.js')}}"></script>
	<!-- Bootstrap -->
	<script src="{{asset('js/bootstrap.min.js')}}"></script>
	<!-- Waypoints -->
	<script src="{{asset('js/jquery.waypoints.min.js')}}"></script>
	<!-- Carousel -->
	<script src="{{('js/owl.carousel.min.js')}}"></script>
	<!-- countTo -->
	<script src="{{asset('js/jquery.countTo.js')}}"></script>
	<!-- Flexslider -->
	<script src="{{asset('js/jquery.flexslider-min.js')}}"></script>
	<!-- Main -->
	<script src="{{asset('js/main.js')}}"></script>

	@include('partials.chatbot')
	<script src="{{ asset('js/chatbot.js') }}"></script>

	</body>
</html>

