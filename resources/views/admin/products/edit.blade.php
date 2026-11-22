@extends('layouts.admin')
@section('title', 'Edit Product - Admin')
@section('content')
<div class="admin-header"><h1>Edit Product</h1></div>
@if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form class="admin-form" action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="form-group"><label>Product Name *</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required></div>
    <div class="form-group"><label>Category *</label><select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}" {{ $product->category_id==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
    <div class="form-group"><label>Description</label><textarea name="description">{{ old('description', $product->description) }}</textarea></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="form-group"><label>Price (Rp) *</label><input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0"></div>
        <div class="form-group"><label>Stock *</label><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"></div>
    </div>
    @if($product->image_path)<div class="form-group"><label>Current Image</label><img src="{{ asset('storage/'.$product->image_path) }}" style="width:120px;border-radius:8px"></div>@endif
    <div class="form-group"><label>Change Image</label><input type="file" name="image" accept="image/*"></div>
    <div class="form-group"><label><input type="checkbox" name="is_bestseller" value="1" {{ $product->is_bestseller?'checked':'' }}> Bestseller</label></div>
    <div class="form-group"><label><input type="checkbox" name="is_active" value="1" {{ $product->is_active?'checked':'' }}> Active</label></div>
    <button type="submit" class="btn btn-primary">Update Product</button>
</form>
@endsection
