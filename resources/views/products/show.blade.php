@extends('layouts.app')

@section('title', $product->name . ' — CYBERGEAR')

@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb-bar">
    <a href="#">GEAR</a>
    <span>›</span>
    <a href="#">PERIPHERALS</a>
    <span>›</span>
    <span class="current">{{ strtoupper($product->name) }}</span>
</div>

<div class="main-container">

    <!-- PRODUCT TOP SECTION -->
    <div class="product-section">

        <!-- GALLERY -->
        <div class="gallery-wrap">
            <div class="main-image-wrap">
                <div class="stock-badge">
                    <span class="stock-dot"></span>
                    READY STOCK
                </div>
                <img id="main-product-image"
                     src="{{ asset($product->main_image ?? 'images/placeholder.jpg') }}"
                     alt="{{ $product->name }}">
            </div>

            <div class="thumbnail-grid">
                @php $gallery = $product->gallery_images ?? []; @endphp
                @foreach($gallery as $i => $img)
                    @if($i < 3)
                        <div class="thumbnail-item {{ $i === 0 ? 'active' : '' }}"
                             data-src="{{ asset($img) }}">
                            <img src="{{ asset($img) }}" alt="Gallery {{ $i+1 }}">
                        </div>
                    @elseif($i === 3)
                        <div class="thumbnail-item" data-src="{{ asset($img) }}">
                            <img src="{{ asset($img) }}" alt="Gallery {{ $i+1 }}">
                            @if(count($gallery) > 4)
                                <div class="thumb-more-overlay">+{{ count($gallery) - 3 }}</div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <!-- PRODUCT INFO -->
        <div class="product-info">
            <div class="product-series">
                <span class="series-icon"><i class="fas fa-circle-check"></i></span>
                {{ strtoupper($product->series ?? '') }}
            </div>

            <h1 class="product-title">{{ $product->name }}</h1>
            <p class="product-subtitle">{{ $product->short_description }}</p>

            <div class="price-row">
                <span class="price-current">{{ $product->formatted_price }}</span>
                @if($product->original_price)
                    <span class="price-original">{{ $product->formatted_original_price }}</span>
                    <span class="discount-badge">-{{ $product->discount_percent }}%</span>
                @endif
            </div>

            @if($product->tech_tags)
                <div class="tech-config-label">Technical Configuration</div>
                <div class="tech-tags">
                    @foreach($product->tech_tags as $tag)
                        <span class="tech-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            @endif

            <button class="btn-buy-now" id="btn-buy">
                <i class="fas fa-bolt"></i> BUY NOW
            </button>
            <button class="btn-add-cart" id="btn-cart">
                <i class="fas fa-cart-shopping"></i> ADD TO CART
            </button>

            <div class="shipping-banner">
                <div class="shipping-icon"><i class="fas fa-truck-fast"></i></div>
                <div>
                    <div class="shipping-title">Rapid Deployment</div>
                    <div class="shipping-desc">Ships within 24 hours. Global tactical logistics enabled.</div>
                </div>
            </div>
        </div>
    </div>

    <hr class="section-divider">

    <!-- BOTTOM CONTENT GRID -->
    <div class="bottom-grid">

        <!-- LEFT: Mission + Specs -->
        <div>
            <!-- Mission Overview -->
            <h2 class="section-heading">Mission Overview</h2>
            <p class="mission-text">{{ $product->long_description }}</p>

            <!-- Feature Cards -->
            <div class="feature-cards">
                @if($product->feature_1_title)
                    <div class="feature-card">
                        <div class="feature-card-title">{{ $product->feature_1_title }}</div>
                        <p class="feature-card-desc">{{ $product->feature_1_desc }}</p>
                    </div>
                @endif
                @if($product->feature_2_title)
                    <div class="feature-card">
                        <div class="feature-card-title">{{ $product->feature_2_title }}</div>
                        <p class="feature-card-desc">{{ $product->feature_2_desc }}</p>
                    </div>
                @endif
            </div>

            <!-- Technical Specs -->
            <div class="specs-section">
                <h2 class="section-heading">Technical Specifications</h2>
                <table class="specs-table">
                    <thead>
                        <tr>
                            <th>Parameter</th>
                            <th>Specification</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($product->switch_type)
                            <tr><td>Switch Type</td><td>{{ $product->switch_type }}</td></tr>
                        @endif
                        @if($product->polling_rate)
                            <tr><td>Polling Rate</td><td>{{ $product->polling_rate }}</td></tr>
                        @endif
                        @if($product->connectivity)
                            <tr><td>Connectivity</td><td>{{ $product->connectivity }}</td></tr>
                        @endif
                        @if($product->backlighting)
                            <tr><td>Backlighting</td><td>{{ $product->backlighting }}</td></tr>
                        @endif
                        @if($product->chassis)
                            <tr><td>Chassis</td><td>{{ $product->chassis }}</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RIGHT: Sidebar -->
        <div class="sidebar">

            <!-- Stock Status -->
            <div class="stock-card">
                <div class="stock-card-header">
                    <span class="stock-label">Stock Status</span>
                    <span class="stock-critical">
                        <i class="fas fa-bolt"></i> CRITICAL
                    </span>
                </div>
                <div class="stock-progress-bar">
                    <div class="stock-progress-fill" id="stock-fill"
                         data-pct="{{ min(100, round($product->stock_qty / 100 * 100)) }}"
                         style="width: 0%"></div>
                </div>
                <div class="stock-note">
                    Only {{ $product->stock_qty }} units remaining in current deployment wave.
                </div>
            </div>

            <!-- Reviews -->
            <div class="reviews-card">
                <div class="reviews-heading">Field Reviews</div>

                @foreach($product->reviews as $i => $review)
                    @if($i > 0)<hr class="review-divider">@endif
                    <div class="review-item">
                        <div class="review-stars">
                            @for($s = 1; $s <= 5; $s++)
                                <span class="{{ $s <= $review->rating ? '' : 'star-empty' }}">★</span>
                            @endfor
                        </div>
                        <p class="review-text">"{{ $review->review_text }}"</p>
                        <div class="review-author">
                            {{ $review->reviewer_name }}
                            @if($review->reviewer_tag)
                                // {{ $review->reviewer_tag }}
                            @endif
                        </div>
                    </div>
                @endforeach

                <a href="#" class="btn-view-all">
                    View All {{ $product->reviews->count() * 62 }} Intel Reports
                </a>
            </div>
        </div>

    </div>
</div>
@endsection