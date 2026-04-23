@extends('layouts.app')

@section('title', 'Gear — CYBERGEAR')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/product-list.css') }}">
@endpush

@section('content')

<!-- HERO BANNER -->
<div class="hero-banner">
    <img src="{{ asset('images/hero-banner.png') }}" alt="Hero Banner">
    <div class="hero-content">
        <div class="hero-badges">
            <div class="hero-badge-stock">
                <span class="stock-dot"></span> READY STOCK
            </div>
            <span class="hero-badge-label">SPRING DROPS 2024</span>
        </div>
        <h1 class="hero-title">
            Neural-Link
            <span>Pro Series</span>
        </h1>
        <p class="hero-desc">Zero latency. Infinite precision. The professional's choice for tactical dominance in the arena.</p>
        <a href="#catalog" class="btn-shop-featured">
            Shop Featured <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="hero-dots">
        <div class="hero-dot active"></div>
        <div class="hero-dot"></div>
        <div class="hero-dot"></div>
    </div>
</div>

<!-- CATALOG -->
<div class="catalog-section" id="catalog">

    <!-- FILTERS -->
    <aside class="filters-sidebar">
        <div class="filters-title">Filters</div>

        <!-- Categories -->
        <div class="filter-group">
            <div class="filter-group-label">Categories</div>
            <a href="{{ route('products.index') }}"
               class="filter-item {{ !request('category') ? 'active' : '' }}">
                <span class="filter-item-name">All</span>
                <span class="filter-item-count">{{ $counts->sum() }}</span>
            </a>
            @foreach(['keyboards','mice','audio','monitors','components'] as $cat)
                <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $cat])) }}"
                   class="filter-item {{ request('category') === $cat ? 'active' : '' }}">
                    <span class="filter-item-name">{{ ucfirst($cat) }}</span>
                    <span class="filter-item-count">{{ str_pad($counts[$cat] ?? 0, 2, '0', STR_PAD_LEFT) }}</span>
                </a>
            @endforeach
        </div>

        <!-- Price Range -->
        <div class="filter-group">
            <div class="filter-group-label">Price Range</div>
            <div class="price-range-labels">
                <span>RP 0</span>
                <span>RP 10.000.000+</span>
            </div>
            <input type="range" class="price-range-input" min="0" max="15000000" step="100000" value="15000000">
        </div>

        <!-- Technical -->
        <div class="filter-group">
            <div class="filter-group-label">Technical</div>
            <div class="filter-checkbox-item">
                <input type="checkbox" id="wireless">
                <label for="wireless">Wireless Only</label>
            </div>
            <div class="filter-checkbox-item">
                <input type="checkbox" id="mechanical" checked>
                <label for="mechanical">Mechanical</label>
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="btn-reset-filters">Reset Filters</a>
    </aside>

    <!-- PRODUCTS AREA -->
    <div class="products-area">

        <!-- Toolbar -->
        <div class="products-toolbar">
            <span class="results-count">
                Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} results
            </span>
            <div class="sort-wrap">
                <span class="sort-label">Sort By:</span>
                <select class="sort-select" onchange="window.location=this.value">
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'popular'])) }}"
                        {{ request('sort','popular') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}"
                        {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}"
                        {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'newest'])) }}"
                        {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                </select>
            </div>
        </div>

        <!-- Grid -->
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card">
                    <div class="card-image-wrap">
                        @if($product->stock_status === 'ready')
                            <div class="card-badge badge-ready">
                                <span class="stock-dot"></span> Ready Stock
                            </div>
                        @elseif($product->is_pre_order)
                            <div class="card-badge badge-preorder">
                                ◎ Pre-Order
                            </div>
                        @endif

                        @if($product->is_hot_sell)
                            <div class="card-badge badge-hot" style="{{ $product->stock_status === 'ready' ? 'top:40px' : '' }}">
                                Hot Sell
                            </div>
                        @endif

                        <img src="{{ asset($product->main_image ?? 'images/placeholder.png') }}"
                             alt="{{ $product->name }}">

                        <button class="card-wishlist"><i class="far fa-heart"></i></button>
                    </div>

                    <div class="card-body">
                        @if($product->spec_tags)
                            <div class="card-spec-tags">
                                @foreach($product->spec_tags as $tag)
                                    <span class="card-spec-tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif

                        <a href="{{ route('product.show', $product->slug) }}" class="card-name">
                            {{ $product->name }}
                        </a>

                        <p class="card-desc">{{ $product->list_description }}</p>

                        <div class="card-footer">
                            <span class="card-price">{{ $product->formatted_price }}</span>
                            <button class="btn-quick-add">
                                Quick Add <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrap">
            @if($products->onFirstPage())
                <span class="page-btn">‹</span>
            @else
                <a href="{{ $products->previousPageUrl() }}" class="page-btn">‹</a>
            @endif

            @for($i = 1; $i <= $products->lastPage(); $i++)
                @if($i === 1 || $i === $products->lastPage() || abs($i - $products->currentPage()) <= 1)
                    <a href="{{ $products->url($i) }}"
                       class="page-btn {{ $products->currentPage() === $i ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @elseif(abs($i - $products->currentPage()) === 2)
                    <span class="page-btn dots">...</span>
                @endif
            @endfor

            @if($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}" class="page-btn">›</a>
            @else
                <span class="page-btn">›</span>
            @endif
        </div>

    </div>
</div>
@endsection