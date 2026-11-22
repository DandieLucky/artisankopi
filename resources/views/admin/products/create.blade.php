@extends('layouts.admin')
@section('title', 'Add Product - Admin')
@section('content')
<div class="admin-header"><h1>Add New Product</h1></div>
@if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form class="admin-form" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group"><label>Product Name *</label><input type="text" name="name" value="{{ old('name') }}" required></div>
    <div class="form-group"><label>Category *</label><select name="category_id" required><option value="">Select category</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>@endforeach</select></div>
    <div class="form-group"><label>Description</label><textarea name="description">{{ old('description') }}</textarea></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="form-group"><label>Price (Rp) *</label><input type="number" name="price" value="{{ old('price') }}" required min="0"></div>
        <div class="form-group"><label>Stock *</label><input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0"></div>
    </div>
    <div class="form-group"><label>Product Image</label><input type="file" name="image" accept="image/*"></div>
    <div class="form-group"><label><input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller')?'checked':'' }}> Mark as Bestseller</label></div>
    <div class="form-group"><label><input type="checkbox" name="is_active" value="1" {{ old('is_active', true)?'checked':'' }}> Active</label></div>
    <button type="submit" class="btn btn-primary">Create Product</button>
</form>
@endsection
