@extends('layouts.admin')
@section('title', 'Edit Category - Admin')
@section('content')
<div class="admin-header"><h1>Edit Category</h1></div>
@if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form class="admin-form" action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="form-group"><label>Name *</label><input type="text" name="name" value="{{ old('name', $category->name) }}" required></div>
    <div class="form-group"><label>Description</label><textarea name="description">{{ old('description', $category->description) }}</textarea></div>
    @if($category->image_path)<div class="form-group"><label>Current Image</label><img src="{{ asset('storage/'.$category->image_path) }}" style="width:120px;border-radius:8px"></div>@endif
    <div class="form-group"><label>Change Image</label><input type="file" name="image" accept="image/*"></div>
    <button type="submit" class="btn btn-primary">Update Category</button>
</form>
@endsection
