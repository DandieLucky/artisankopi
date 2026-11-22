@extends('layouts.app')
@section('title', 'Login Admin - Foodie Coffee')
@section('content')
<section class="auth-page">
    <div class="auth-card">
        <h1>Admin Panel ☕</h1>
        <p class="subtitle">Login khusus untuk Admin</p>
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <div class="form-group"><label><input type="checkbox" name="remember"> Ingat saya</label></div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
        <p class="auth-footer"><a href="{{ route('home') }}">← Kembali ke Beranda</a></p>
    </div>
</section>
@endsection
