@extends('layouts.app')
@section('title', 'Foodie Coffee - Premium Coffee Experience')
@section('content')
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Savor Every Sip of <span>Perfection</span></h1>
            <p>From single-origin beans to expertly crafted espresso drinks, discover your perfect cup at Foodie Coffee. Handcrafted with passion, served with love.</p>
            <a href="{{ route('menu') }}" class="btn btn-accent btn-lg">Explore Our Menu →</a>
        </div>
        <div class="hero-visual"><div class="coffee-icon">☕</div></div>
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
            <h2>☕ Bestsellers</h2>
            <p>Our most loved coffees, handpicked for you</p>
            <div class="divider"></div>
        </div>
        <div class="products-grid">
            @foreach($bestsellers as $product)
            <div class="product-card">
                <div class="card-image">
                    @if($product->image_path)
                        <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                    @else
                        <div class="placeholder-img">☕</div>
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
