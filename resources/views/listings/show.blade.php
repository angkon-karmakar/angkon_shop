@extends('layouts.app')

@section('title', $listing->title . ' — ' . config('app.name'))

@section('content')
    <div class="container" style="padding-bottom:2rem;">
        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1.1rem; font-size:0.88rem; color:var(--text-muted);">
            <a href="{{ route('home') }}" style="color:var(--primary-hover); font-weight:600;">Home</a>
            <span>/</span>
            <a href="{{ route('shop') }}" style="color:var(--primary-hover); font-weight:600;">Shop</a>
            <span>/</span>
            @if ($listing->category)
                <a href="{{ route('shop', ['category' => $listing->category->slug]) }}" style="color:var(--primary-hover); font-weight:600;">
                    {{ $listing->category->name }}
                </a>
                <span>/</span>
            @endif
            <span>{{ $listing->title }}</span>
        </div>

        <div class="detail-grid">
            <div class="detail-image">
                @if ($listing->image_path)
                    <img src="{{ asset('storage/' . $listing->image_path) }}" alt="{{ $listing->title }}">
                @else
                    <div class="thumb-placeholder" style="font-size:1.1rem;">
                        <div style="font-size:3rem; margin-bottom:0.4rem;">{{ $listing->category?->icon ?? '📦' }}</div>
                        <div>{{ $listing->title }}</div>
                        <div style="font-size:0.8rem; color:var(--text-muted); font-weight:500; margin-top:0.25rem;">
                            Admin image upload will be enabled in Phase 3
                        </div>
                    </div>
                @endif
            </div>

            <div class="panel">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:0.5rem; margin-bottom:0.7rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        <span class="badge badge-{{ $listing->status->value }}">{{ $listing->status->label() }}</span>
                        @if ($listing->category)
                            <span class="badge" style="background:#f0fdfa; color:#0f766e;">{{ $listing->category->icon }} {{ $listing->category->name }}</span>
                        @endif
                    </div>
                    <span style="font-size:0.8rem; color:var(--text-muted);">Slug: <code>{{ $listing->slug }}</code></span>
                </div>

                <h1 style="margin:0 0 0.5rem; font-size:1.7rem; line-height:1.25;">{{ $listing->title }}</h1>

                <div style="font-size:1.85rem; font-weight:800; color:var(--primary-hover); margin:0.65rem 0 1rem;">
                    ${{ number_format((float) $listing->price, 2) }}
                </div>

                <p style="color:var(--text-muted); white-space:pre-line; margin:0 0 1.35rem;">{{ $listing->description }}</p>

                <div style="background:#f8fafc; border:1px solid var(--border); border-radius:9px; padding:0.8rem 1rem; margin-bottom:1.2rem; font-size:0.88rem;">
                    <div><strong>Sold &amp; Fulfilled by:</strong> {{ config('app.name', 'Angkon Shop') }} (Official Store)</div>
                    <div style="color:var(--text-muted); font-size:0.8rem; margin-top:0.2rem;">
                        MySQL Row ID #{{ $listing->id }} &middot; Updated {{ $listing->updated_at?->diffForHumans() ?? 'recently' }}
                    </div>
                </div>

                @if ($listing->status->value === 'active')
                    <div style="display:flex; gap:0.75rem; align-items:center;">
                        <input id="detail-qty" type="number" min="1" max="20" value="1" class="input" style="width:82px;" aria-label="Quantity">
                        <button
                            type="button"
                            class="btn btn-primary"
                            style="flex:1;"
                            data-add-to-cart
                            data-use-detail-qty="1"
                            data-slug="{{ $listing->slug }}"
                            data-title="{{ $listing->title }}"
                            data-price="{{ $listing->price }}"
                        >
                            Add to Cart
                        </button>
                    </div>
                @else
                    <div class="notice" style="margin-bottom:0;">
                        This product is currently <strong>{{ $listing->status->label() }}</strong> and unavailable for purchase.
                    </div>
                @endif
            </div>
        </div>

        @if ($relatedListings->isNotEmpty())
            <section style="margin-top:2.75rem;">
                <div class="shelf-header">
                    <h2 class="shelf-title">Related Products</h2>
                    <a href="{{ route('shop') }}" class="see-all">View All &rarr;</a>
                </div>
                <div class="product-grid">
                    @foreach ($relatedListings as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
