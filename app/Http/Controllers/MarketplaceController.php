<?php

namespace App\Http\Controllers;

use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    /**
     * Display the landing page with full-bleed vector hero, categories, and featured shelves.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->withCount(['listings' => fn ($q) => $q->active()])
            ->get();

        $featuredListings = Listing::query()
            ->active()
            ->with('category')
            ->latest()
            ->take(10)
            ->get();

        return view('listings.index', [
            'categories' => $categories,
            'featuredListings' => $featuredListings,
        ]);
    }

    /**
     * Display the distraction-free shop page with search, category, status, and price filters.
     */
    public function shop(Request $request): View
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->withCount(['listings' => fn ($q) => $q->active()])
            ->get();

        $query = Listing::query()->with(['seller', 'category']);

        $categorySlug = trim($request->string('category')->toString());
        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = $categories->firstWhere('slug', $categorySlug);
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        $statusFilter = $request->string('status')->toString();
        if ($statusFilter === 'all') {
            // Show all statuses for owner/dev testing.
        } elseif ($statusFilter !== '' && ListingStatus::tryFrom($statusFilter) !== null) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = ListingStatus::Active->value;
            $query->active();
        }

        $search = trim($request->string('q')->toString());
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        $sort = $request->string('sort')->toString();
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $listings = $query->paginate(15)->withQueryString();

        return view('shop.index', [
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'listings' => $listings,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'sort' => $sort ?: 'newest',
        ]);
    }

    /**
     * Display a single product resolved by its URL slug.
     */
    public function show(Listing $listing): View
    {
        $listing->load(['seller', 'category']);

        $relatedListings = Listing::query()
            ->active()
            ->with('category')
            ->when($listing->category_id, fn ($q) => $q->where('category_id', $listing->category_id))
            ->whereKeyNot($listing->id)
            ->latest()
            ->take(5)
            ->get();

        return view('listings.show', [
            'listing' => $listing,
            'relatedListings' => $relatedListings,
        ]);
    }
}
