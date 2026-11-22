@extends('layouts.admin')
@section('title', 'Products - Admin')
@section('content')
<div class="admin-header"><h1>Products</h1><a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Add Product</a></div>
<table class="admin-table">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Bestseller</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($products as $p)
    <tr>
        <td>@if($p->image_path)<img src="{{ asset('storage/'.$p->image_path) }}" alt="">@else<span>☕</span>@endif</td>
        <td><strong>{{ $p->name }}</strong></td>
        <td>{{ $p->category->name }}</td>
        <td>{{ $p->formatted_price }}</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->is_bestseller ? '⭐' : '—' }}</td>
        <td style="display:flex;gap:8px">
            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-accent">Edit</a>
            <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table>
<div class="pagination">{{ $products->links('pagination') }}</div>
@endsection
