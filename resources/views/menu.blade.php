@extends('layouts.app')
@section('title', 'Menu - Artisan Kopi')
@section('content')
<section class="menu-page-section">
    <div class="container">
        
        {{-- Table Banner for Customer Context --}}
        @if(session('table_number'))
        <div class="menu-table-alert">
            <span class="icon"><x-icon name="chair" :size="16" /></span>
            <div>
                <strong>Meja {{ session('table_number') }}</strong>
                <span>Pesanan akan langsung diantar ke meja Anda</span>
            </div>
        </div>
        @endif

        <div class="section-header" style="margin-bottom: 20px;">
            <h2>Pilihan Menu</h2>
            <p>Silakan pilih kopi dan menu favorit Anda</p>
            <div class="divider"></div>
        </div>

        {{-- Filter & Search Bar Mobile Friendly --}}
        <div class="filter-bar">
            <div class="category-scroll-container">
                <a href="{{ route('menu') }}" class="filter-btn {{ !request('category') || request('category')=='all' ? 'active' : '' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('menu', ['category'=>$cat->id]) }}" class="filter-btn {{ request('category')==$cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <div class="search-box">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                <form action="{{ route('menu') }}" method="GET" id="searchForm">
                    @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                    <input type="text" name="search" placeholder="Cari menu kopi..." value="{{ request('search') }}" onchange="this.form.submit()">
                </form>
            </div>
        </div>

        @if($products->count())
        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card">
                <div class="card-image">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                    @else
                        <div class="placeholder-img"><x-icon name="cup" :size="56" :stroke="1.4" /></div>
                    @endif
                    @if($product->is_bestseller)<span class="badge">Favorit</span>@endif
                </div>
                <div class="card-body">
                    <div class="card-category">{{ $product->category->name }}</div>
                    <h3 class="card-title">
                        <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                    </h3>
                    <p class="card-desc">{{ Str::limit($product->description, 60) }}</p>
                </div>
                <div class="card-footer">
                    <span class="card-price">{{ $product->formatted_price }}</span>
                    <button class="btn btn-sm btn-primary add-to-cart-btn" onclick="addToCart({{ $product->id }})">
                        + Tambah
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pagination">{{ $products->appends(request()->query())->links('pagination') }}</div>
        @else
        <div class="empty-cart">
            <div class="icon"><x-icon name="search" :size="18" /></div>
            <h2>Menu tidak ditemukan</h2>
            <p>Coba kata kunci pencarian atau kategori lain</p>
            <a href="{{ route('menu') }}" class="btn btn-primary" style="margin-top:12px">Lihat Semua Menu</a>
        </div>
        @endif
    </div>
</section>
@endsection
