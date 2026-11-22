@extends('layouts.admin')
@section('title', 'Add Category - Admin')
@section('content')
<div class="admin-header"><h1>Add Category</h1></div>
@if($errors->any())<div class="alert alert-error">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form class="admin-form" action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group"><label>Name *</label><input type="text" name="name" value="{{ old('name') }}" required></div>
    <div class="form-group"><label>Description</label><textarea name="description">{{ old('description') }}</textarea></div>
    <div class="form-group"><label>Image</label><input type="file" name="image" accept="image/*"></div>
    <button type="submit" class="btn btn-primary">Create Category</button>
</form>
@endsection
