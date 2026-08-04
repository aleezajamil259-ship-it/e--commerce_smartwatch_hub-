<div class="col-md-4 text-center animate-box">
    <div class="product">
        <div class="product-grid" style="background-image:url({{ $product->image ? $product->image_url : asset('images/product-' . (($loop->iteration % 6) ?: 6) . '.jpg') }});">
            @if ($product->compare_price && $product->compare_price > $product->price)
                <span class="sale">Sale</span>
            @endif
            <div class="inner">
                <p>
                    @if ($product->stock > 0)
                        <form action="{{ route('cart.store', $product) }}" method="POST" class="cart-add-form">
                            @csrf
                            <button type="submit" class="icon" title="Add to cart"><i class="icon-shopping-cart"></i></button>
                        </form>
                    @endif
                    <a href="{{ route('products.show', $product) }}" class="icon" title="View product"><i class="icon-eye"></i></a>
                </p>
            </div>
        </div>
        <div class="desc">
            <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
            <span class="price">${{ number_format($product->price, 2) }}</span>
        </div>
    </div>
</div>
