@extends('layouts.header')
@section('title', $product->name)

@section('content')
    <header id="fh5co-header" class="fh5co-cover fh5co-cover-sm" role="banner" style="background-image:url({{ $product->image ? $product->image_url : asset('images/product-1.jpg') }});">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2 text-center">
                    <div class="display-t">
                        <div class="display-tc animate-box" data-animate-effect="fadeIn">
                            <h1>{{ $product->name }}</h1>
                            <h2>
                                @if ($product->category)
                                    <a href="{{ route('shop') }}">{{ $product->category->name }}</a>
                                @else
                                    SmartWatch Hub
                                @endif
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div id="fh5co-product">
        <div class="container">
            <div class="row animate-box">
                <div class="col-md-5">
                    <div class="product-detail-image">
                        @if ($product->image)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-responsive">
                        @else
                            <img src="{{ asset('images/product-1.jpg') }}" alt="{{ $product->name }}" class="img-responsive">
                        @endif
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="product-detail-info">
                        @if ($product->category)
                            <p class="product-detail-category">{{ $product->category->name }}</p>
                        @endif

                        <h2>{{ $product->name }}</h2>

                        <div class="product-detail-price">
                            @if ($product->compare_price && $product->compare_price > $product->price)
                                <span class="price-compare">£{{ number_format($product->compare_price, 2) }}</span>
                                <span class="price-sale">£{{ number_format($product->price, 2) }}</span>
                                <span class="badge-sale">Sale</span>
                            @else
                                <span class="price-current">£{{ number_format($product->price, 2) }}</span>
                            @endif
                        </div>

                        @if ($product->description)
                            <p class="product-detail-description">{{ $product->description }}</p>
                        @endif

                        <ul class="product-detail-meta">
                            @if ($product->sku)
                                <li><strong>SKU:</strong> {{ $product->sku }}</li>
                            @endif
                            <li>
                                <strong>Availability:</strong>
                                @if ($product->stock > 0)
                                    <span class="text-success">In Stock ({{ $product->stock }} available)</span>
                                @else
                                    <span class="text-danger">Out of Stock</span>
                                @endif
                            </li>
                        </ul>

                        <div class="product-detail-actions">
                            @if ($product->stock > 0)
                                <form action="{{ route('cart.store', $product) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
                                </form>
                            @else
                                <button type="button" class="btn btn-default btn-lg" disabled>Out of Stock</button>
                            @endif
                            <a href="{{ route('shop') }}" class="btn btn-outline btn-lg">Back to Shop</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($relatedProducts->isNotEmpty())
        <div id="fh5co-product" class="fh5co-bg-section">
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <span>Related</span>
                        <h2>You May Also Like</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach ($relatedProducts as $relatedProduct)
                        @include('partials.product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    .product-detail-image img {
        width: 100%;
        border-radius: 4px;
    }
    .product-detail-info {
        padding: 20px 0 20px 30px;
    }
    .product-detail-category {
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 12px;
        color: #999;
        margin-bottom: 10px;
    }
    .product-detail-info h2 {
        margin-top: 0;
        margin-bottom: 20px;
    }
    .product-detail-price {
        margin-bottom: 25px;
    }
    .product-detail-price .price-current,
    .product-detail-price .price-sale {
        font-size: 28px;
        font-weight: 700;
        color: #000;
    }
    .product-detail-price .price-compare {
        font-size: 20px;
        color: #999;
        text-decoration: line-through;
        margin-right: 10px;
    }
    .product-detail-price .badge-sale {
        display: inline-block;
        background: #d9534f;
        color: #fff;
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 3px;
        margin-left: 10px;
        vertical-align: middle;
    }
    .product-detail-description {
        line-height: 1.8;
        color: #555;
        margin-bottom: 25px;
    }
    .product-detail-meta {
        list-style: none;
        padding: 0;
        margin: 0 0 30px;
    }
    .product-detail-meta li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }
    .product-detail-actions .btn {
        margin-right: 10px;
        margin-bottom: 10px;
    }
    @media (max-width: 991px) {
        .product-detail-info {
            padding: 30px 0 0;
        }
    }
</style>
@endpush
