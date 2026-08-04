@extends('layouts.header')
@section('title', 'SHOP')

@section('content')
	<header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ asset('images/img_bg_5.jpg') }});">
		<div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2 text-center">
					<div class="display-t">
						<div class="display-tc animate-box" data-animate-effect="fadeIn">
							<h1>
								@if (!empty($search))
									Search Results
								@else
									{{ $activeCategory ? $activeCategory->name : 'Products.' }}
								@endif
							</h1>
							<h2>
								@if (!empty($search))
									Showing results for "{{ $search }}"
								@elseif ($activeCategory && $activeCategory->description)
									{{ $activeCategory->description }}
								@else
									Explore our full collection of premium smartwatches
								@endif
							</h2>
							@if ($activeCategory || !empty($search))
								<p style="margin-top: 15px;">
									<a href="{{ route('shop') }}" class="btn btn-primary btn-outline btn-sm">View All Products</a>
								</p>
							@endif
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>

   	<div id="fh5co-product">
		<div class="container">
			@if ($products->isNotEmpty())
				<div class="row">
					@foreach ($products as $product)
						@include('partials.product-card', ['product' => $product])
					@endforeach
				</div>

				@if ($products->hasPages())
					<div class="row">
						<div class="col-md-12 text-center">
							{{ $products->links('pagination::default') }}
						</div>
					</div>
				@endif
			@else
				<div class="row">
					<div class="col-md-8 col-md-offset-2 text-center">
						<p class="text-muted">
							@if (!empty($search))
								No products found for "{{ $search }}". Try a different search term.
							@else
								No products available yet. Please check back soon.
							@endif
						</p>
					</div>
				</div>
			@endif
		</div>
	</div>
@endsection
