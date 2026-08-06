@extends('layouts.header')
@section('title', 'About Us')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/img_bg_2.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>About Us</h1>
							<h2>SmartWatch Hub — Final Year Project</h2>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div id="fh5co-about">
		<div class="container">
			<div class="about-content">
				<div class="row animate-box">
					<div class="col-md-6">
						<div class="desc">
							<h3>About the Project</h3>
							<p>
								<strong>SmartWatch Hub</strong> is a final year project developed as part of the
								BSc Computer Science programme at the <strong>University of Hertfordshire</strong>
								(module: 6WCM0029).
							</p>
							<p>
								It is an intelligent e-commerce platform for smartwatches, built with
								<strong>Laravel</strong>, featuring a full admin panel for managing categories,
								products, and homepage sliders — along with a conversational AI product assistant
								to help customers find the right watch.
							</p>
						</div>
						<div class="desc">
							<h3>Project Aims</h3>
							<p>
								The aim of this project is to design and implement a modern online watch store that
								combines traditional e-commerce functionality with AI-driven customer support.
							</p>
							<p>
								Key features include product browsing, category filtering, an admin dashboard,
								and an AI chatbot that assists users with product recommendations and enquiries —
								demonstrating practical application of web development and artificial intelligence
								in a real-world retail scenario.
							</p>
						</div>
					</div>
					<div class="col-md-6">
						<img class="img-responsive" src="{{ asset('images/img_bg_1.jpg') }}" alt="SmartWatch Hub">
					</div>
				</div>
			</div>

			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
					<span>Developer</span>
					<h2>Project Author</h2>
					<p>This website was designed and developed as an individual final year project submission.</p>
				</div>
			</div>
			<div class="row">
				<div class="col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2 animate-box" data-animate-effect="fadeIn">
					<div class="fh5co-staff">
						<img src="{{ asset('images/person1.jpg') }}" alt="Aleeza Jamil">
						<h3>Aleeza Jamil</h3>
						<strong class="role">BSc Computer Science Student</strong>
						<p>
							University of Hertfordshire · Final Year Project · SmartWatch Hub —
							An Intelligent E-Commerce Platform with a Conversational AI Product Assistant.
						</p>
					</div>
				</div>
			</div>

			<div class="row animate-box" style="margin-top: 40px;">
				<div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
					<span>Technologies</span>
					<h2>Built With</h2>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-3 col-sm-6 text-center">
					<div class="feature-center">
						<span class="icon"><i class="icon-shop"></i></span>
						<h3>Laravel</h3>
						<p>Backend framework for routing, admin panel, and database management.</p>
					</div>
				</div>
				<div class="col-md-3 col-sm-6 text-center">
					<div class="feature-center">
						<span class="icon"><i class="icon-credit-card"></i></span>
						<h3>E-Commerce</h3>
						<p>Product catalog, categories, sliders, and shop functionality.</p>
					</div>
				</div>
				<div class="col-md-3 col-sm-6 text-center">
					<div class="feature-center">
						<span class="icon"><i class="icon-chat"></i></span>
						<h3>AI Assistant</h3>
						<p>Conversational chatbot to guide customers and answer product queries.</p>
					</div>
				</div>
				<div class="col-md-3 col-sm-6 text-center">
					<div class="feature-center">
						<span class="icon"><i class="icon-shield"></i></span>
						<h3>Admin Panel</h3>
						<p>Manage products, categories, and homepage content from one dashboard.</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div id="fh5co-started">
		<div class="container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center fh5co-heading swh-about-cta-heading">
					<h2>Explore the Store</h2>
					<p>Browse our smartwatch collection or get in touch for more information about this project.</p>
				</div>
			</div>
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center">
					<a href="{{ route('shop') }}" class="btn btn-primary btn-lg" style="margin-right: 10px;">Visit Shop</a>
					<a href="{{ route('contact') }}" class="btn btn-outline btn-lg" style="margin-right: 10px;">Contact Us</a>
					<a href="#"
					   class="btn btn-outline btn-lg js-swh-chat-toggle"
					   aria-expanded="false"
					   aria-controls="swh-chatbot-panel">
						AI Assistant
					</a>
				</div>
			</div>
		</div>
	</div>
@endsection
