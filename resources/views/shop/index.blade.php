@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name . ' — Shop — ' : 'Shop — ') . config('app.name'))
@section('distraction_free', '1')

@section('content')
    <section class="shop-clean-wrap">
        <div class="container">
            <div class="shop-header-row">
                <div>
                    <h1 style="margin:0; font-size:1.5rem;">
                        @if ($activeCategory)
                            {{ $activeCategory->icon }} {{ $activeCategory->name }}
                        @elseif ($search !== '')
                            Results for "{{ $search }}"
                        @else
                            All Products
                        @endif
                    </h1>
                    <p style="margin:0.2rem 0 0; color:var(--text-muted); font-size:0.88rem;">
                        Showing <strong>{{ $listings->count() }}</strong> of <strong>{{ $listings->total() }}</strong> item(s)
                    </p>
                </div>

                <form action="{{ route('shop') }}" method="GET" class="shop-mini-filters">
                    @if ($search !== '')
                        <input type="hidden" name="q" value="{{ $search }}">
                    @endif

                    <select name="category" class="select" aria-label="Category" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="sort" class="select" aria-label="Sort" onchange="this.form.submit()">
                        <option value="newest" @selected($sort === 'newest')>Newest</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                    </select>

                    <select name="status" class="select" aria-label="Availability" onchange="this.form.submit()">
                        <option value="active" @selected($statusFilter === 'active')>In Stock</option>
                        <option value="all" @selected($statusFilter === 'all')>All Statuses</option>
                        <option value="sold" @selected($statusFilter === 'sold')>Sold Out</option>
                    </select>

                    @if ($search !== '' || request('category') || $sort !== 'newest' || $statusFilter !== 'active')
                        <a href="{{ route('shop') }}" class="btn btn-outline btn-sm">Reset</a>
                    @endif
                </form>
            </div>

            @if ($listings->isEmpty())
                <div class="panel" style="text-align:center; padding:3rem 1.25rem;">
                    <h2 style="margin-top:0;">No products found</h2>
                    <p style="color:var(--text-muted); margin-bottom:1.1rem;">Try clearing your search or choosing another category.</p>
                    <a href="{{ route('shop') }}" class="btn btn-primary">Show All Products</a>
                </div>
            @else
                <div class="product-grid reveal-stagger">
                    @foreach ($listings as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                @if ($listings->hasPages())
                    <div class="pagination-wrap">
                        @if ($listings->onFirstPage())
                            <span style="opacity:0.5;">&laquo; Prev</span>
                        @else
                            <a href="{{ $listings->previousPageUrl() }}">&laquo; Prev</a>
                        @endif

                        @for ($page = 1; $page <= $listings->lastPage(); $page++)
                            @if ($page === $listings->currentPage())
                                <span class="active-page">{{ $page }}</span>
                            @else
                                <a href="{{ $listings->url($page) }}">{{ $page }}</a>
                            @endif
                        @endfor

                        @if ($listings->hasMorePages())
                            <a href="{{ $listings->nextPageUrl() }}">Next &raquo;</a>
                        @else
                            <span style="opacity:0.5;">Next &raquo;</span>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
