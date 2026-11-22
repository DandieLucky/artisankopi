@extends('layouts.app')
@section('title', 'Artisan Kopi - Premium Coffee Experience')
@section('content')
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Savor Every Sip of <span>Perfection</span></h1>
            <p>From single-origin beans to expertly crafted espresso drinks, discover your perfect cup at Artisan Kopi. Handcrafted with passion, served with love.</p>
            <a href="{{ route('menu') }}" class="btn btn-accent btn-lg">Explore Our Menu →</a>
        </div>
        <div class="hero-visual">
            <div class="coffee-illustration-wrapper">
                <!-- Floating coffee beans micro-animations -->
                <svg class="floating-bean floating-bean-1" viewBox="0 0 24 24" fill="#6F4E37">
                    <path d="M12 2C7.03 2 3 6.03 3 11c0 3.31 1.79 6.2 4.47 7.76.24-.65.59-1.35 1.07-2.07C7.4 14.9 6.7 12.8 7 10.5c.34-2.58 2.21-4.66 4.76-5.28 1.54-.37 3.03-.17 4.28.45C17.2 4.09 14.81 2 12 2zm1 4.5c-.32 0-.64.03-.95.09-2.14.44-3.7 2.19-3.98 4.34-.23 1.8.31 3.47 1.35 4.67.65-.95 1.48-1.78 2.45-2.43 1.34-.9 2.87-1.42 4.43-1.5-.18-2.91-2.42-5.17-3.3-5.17z"/>
                </svg>
                <svg class="floating-bean floating-bean-2" viewBox="0 0 24 24" fill="#8B5A2B">
                    <path d="M12 2C7.03 2 3 6.03 3 11c0 3.31 1.79 6.2 4.47 7.76.24-.65.59-1.35 1.07-2.07C7.4 14.9 6.7 12.8 7 10.5c.34-2.58 2.21-4.66 4.76-5.28 1.54-.37 3.03-.17 4.28.45C17.2 4.09 14.81 2 12 2zm1 4.5c-.32 0-.64.03-.95.09-2.14.44-3.7 2.19-3.98 4.34-.23 1.8.31 3.47 1.35 4.67.65-.95 1.48-1.78 2.45-2.43 1.34-.9 2.87-1.42 4.43-1.5-.18-2.91-2.42-5.17-3.3-5.17z"/>
                </svg>

                <!-- Natural Steaming Coffee Cup SVG -->
                <svg class="coffee-svg-cup" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g stroke="#C49B71" stroke-width="3" stroke-linecap="round">
                        <path class="steam-path" d="M60 45 C 55 35, 65 25, 60 15" />
                        <path class="steam-path" d="M78 40 C 85 30, 72 20, 78 8" />
                        <path class="steam-path" d="M96 45 C 92 35, 102 25, 96 15" />
                    </g>
                    <ellipse cx="80" cy="140" rx="60" ry="10" fill="#E8D8C8" stroke="#6F4E37" stroke-width="3"/>
                    <ellipse cx="80" cy="138" rx="48" ry="7" fill="#D7C4B2"/>
                    <path d="M35 60 L45 125 C 47 133, 113 133, 115 125 L125 60 Z" fill="#FBF7F2" stroke="#6F4E37" stroke-width="4"/>
                    <path d="M120 70 C 145 72, 145 110, 113 112" fill="none" stroke="#6F4E37" stroke-width="4" stroke-linecap="round"/>
                    <ellipse cx="80" cy="62" rx="45" ry="12" fill="#5A3825" stroke="#6F4E37" stroke-width="3"/>
                    <ellipse cx="80" cy="62" rx="38" ry="9" fill="#3D2314"/>
                    <path d="M72 61 C 77 58, 83 58, 88 61 C 83 63, 77 63, 72 61 Z" fill="#C49B71" opacity="0.8"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<section class="section" style="background:var(--white)">
    <div class="container">
        <div class="section-header">
            <h2>Our Categories</h2>
            <p>Find the perfect coffee style for your taste</p>
            <div class="divider"></div>
        </div>
        <div class="categories-grid">
            @foreach($categories as $cat)
            <a href="{{ route('menu', ['category' => $cat->id]) }}" class="category-card">
                <h3>{{ $cat->name }}</h3>
                <p>{{ $cat->description }}</p>
                <div class="count">{{ $cat->products_count }} products</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Bestsellers</h2>
            <p>Our most loved coffees, handpicked for you</p>
            <div class="divider"></div>
        </div>
        <div class="products-grid">
            @foreach($bestsellers as $product)
            <div class="product-card">
                <div class="card-image">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                    @else
                        <div class="placeholder-img"><x-icon name="cup" :size="56" :stroke="1.4" /></div>
                    @endif
                    <span class="badge">Bestseller</span>
                </div>
                <div class="card-body">
                    <div class="card-category">{{ $product->category->name }}</div>
                    <h3 class="card-title"><a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a></h3>
                    <p class="card-desc">{{ $product->description }}</p>
                </div>
                <div class="card-footer">
                    <span class="card-price">{{ $product->formatted_price }}</span>
                    <button class="btn btn-sm btn-primary" onclick="addToCart({{ $product->id }})">+ Keranjang</button>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:40px">
            <a href="{{ route('menu') }}" class="btn btn-outline btn-lg">Lihat Semua Menu →</a>
        </div>
    </div>
</section>
@endsection
