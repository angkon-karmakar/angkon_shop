<article class="product-card">
    <a href="{{ route('listings.show', $product) }}" class="product-thumb">
        @if ($product->image_path)
            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}">
        @else
            <div class="thumb-placeholder">
                <div style="font-size:1.7rem; margin-bottom:0.2rem;">{{ $product->category?->icon ?? '📦' }}</div>
                <div>{{ \Illuminate\Support\Str::limit($product->title, 26) }}</div>
            </div>
        @endif
        @if ($product->status->value !== 'active')
            <span class="badge badge-{{ $product->status->value }}">{{ $product->status->label() }}</span>
        @endif
    </a>

    <div class="product-body">
        @if ($product->category)
            <span class="product-cat">{{ $product->category->name }}</span>
        @endif

        <h3 class="product-title">
            <a href="{{ route('listings.show', $product) }}">{{ $product->title }}</a>
        </h3>

        <div class="product-price">${{ number_format((float) $product->price, 2) }}</div>

        @if ($product->status->value === 'active')
            <button
                type="button"
                class="btn btn-primary btn-sm product-cta"
                data-add-to-cart
                data-slug="{{ $product->slug }}"
                data-title="{{ $product->title }}"
                data-price="{{ $product->price }}"
            >
                Add to Cart
            </button>
        @else
            <a href="{{ route('listings.show', $product) }}" class="btn btn-outline btn-sm product-cta">
                {{ $product->status->label() }}
            </a>
        @endif
    </div>
</article>
