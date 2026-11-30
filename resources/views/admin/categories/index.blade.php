@extends('layouts.admin')
@section('title', 'Categories - Admin')
@section('content')
<div class="admin-header"><h1>Categories</h1><a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Add Category</a></div>
<div class="admin-table-wrap"><table class="admin-table">
    <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
    <tbody>
    @foreach($categories as $c)
    <tr>
        <td><strong>{{ $c->name }}</strong></td>
        <td>{{ $c->slug }}</td>
        <td>{{ $c->products_count }}</td>
        <td style="display:flex;gap:8px">
            <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-accent">Edit</a>
            <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
        </td>
    </tr>
    @endforeach
    </tbody>
</table></div>
@endsection
