@extends('layouts.app')
@section('title', $product->name . ' - Artisan Kopi')
@section('content')
<section class="section">
    <div class="container">
        <div class="product-detail">
            <div class="detail-image">
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                @else
                    <div class="placeholder-lg"><x-icon name="cup" :size="72" :stroke="1.3" /></div>
                @endif
            </div>
            <div class="detail-info">
                <div class="detail-category">{{ $product->category->name }}</div>
                <h1>{{ $product->name }}</h1>
                <div class="detail-price">{{ $product->formatted_price }}</div>
                <p class="detail-desc">{{ $product->description }}</p>
                <div class="stock-info">
                    @if($product->stock > 0)
                        <span class="in-stock"><x-icon name="check" :size="14" /> Tersedia ({{ $product->stock }} stok)</span>
                    @else
                        <span class="out-stock"><x-icon name="close" :size="14" /> Stok Habis</span>
                    @endif
                </div>
                @if($product->stock > 0)
                <div class="qty-selector">
                    <button onclick="changeQty(-1)">−</button>
                    <input type="number" id="qty" value="1" min="1" max="{{ $product->stock }}" readonly>
                    <button onclick="changeQty(1)">+</button>
                </div>
                <button class="btn btn-primary btn-lg" onclick="addToCart({{ $product->id }}, document.getElementById('qty').value)">
                    Tambah ke Keranjang
                </button>
                @endif
            </div>
        </div>

        @if($related->count())
        <div style="margin-top:60px">
            <div class="section-header"><h2>Mungkin Kamu Suka</h2><div class="divider"></div></div>
            <div class="products-grid">
                @foreach($related as $rel)
                <div class="product-card">
                    <div class="card-image">
                        @if($rel->image_path)<img src="{{ asset('storage/'.$rel->image_path) }}" alt="{{ $rel->name }}">@else<div class="placeholder-img"><x-icon name="cup" :size="40" :stroke="1.5" /></div>@endif
                    </div>
                    <div class="card-body">
                        <div class="card-category">{{ $rel->category->name }}</div>
                        <h3 class="card-title"><a href="{{ route('product.show', $rel->slug) }}">{{ $rel->name }}</a></h3>
                    </div>
                    <div class="card-footer">
                        <span class="card-price">{{ $rel->formatted_price }}</span>
                        <button class="btn btn-sm btn-primary" onclick="addToCart({{ $rel->id }})">+ Keranjang</button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
@section('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('qty');
    let val = parseInt(input.value) + delta;
    val = Math.max(1, Math.min(val, parseInt(input.max)));
    input.value = val;
}
</script>
@endsection
