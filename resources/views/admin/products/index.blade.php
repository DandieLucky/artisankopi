@extends('layouts.admin')
@section('title', 'Katalog Menu Produk - Admin')
@section('content')
<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
    <div>
        <h1><x-icon name="cup" :size="24" /> Katalog Menu Produk</h1>
        <p style="color: var(--text-light); margin-top: 4px;">Kelola daftar minuman, harga, stok, dan foto produk.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">+ Tambah Produk Baru</a>
</div>

{{-- Filters --}}
<div style="background: var(--white); padding: 16px 20px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 24px;">
    <form action="{{ route('admin.products.index') }}" method="GET" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama kopi..." value="{{ request('search') }}" style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
        </div>
        <div>
            <select name="category" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
        @if(request()->hasAny(['search', 'category']))
            <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline">Reset</a>
        @endif
    </form>
</div>

<div style="background: var(--white); border-radius: 12px; box-shadow: var(--shadow);" class="admin-table-wrap">
    <table class="admin-table" style="width: 100%;">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Favorit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($products as $p)
        <tr>
            <td>
                @if($p->image_url)
                    <img src="{{ $p->image_url }}" alt="{{ $p->name }}" style="width: 44px; height: 44px; object-fit: cover; border-radius: 6px; border: 1px solid #eee;">
                @else
                    <span style="display: inline-flex; width: 44px; height: 44px; background: #f4efe9; align-items: center; justify-content: center; border-radius: 6px;"><x-icon name="cup" :size="22" :stroke="1.6" /></span>
                @endif
            </td>
            <td><strong>{{ $p->name }}</strong></td>
            <td>{{ $p->category->name }}</td>
            <td><strong>{{ $p->formatted_price }}</strong></td>
            <td>
                <span style="font-weight: 600; {{ $p->stock <= 5 ? 'color: red;' : '' }}">
                    {{ $p->stock }}
                </span>
            </td>
            <td>
                @if($p->is_active)
                    <span style="background: #D1FAE5; color: #065F46; padding: 3px 8px; border-radius: 999px; font-size: 0.78rem; font-weight: 600;">Aktif</span>
                @else
                    <span style="background: #FEE2E2; color: #991B1B; padding: 3px 8px; border-radius: 999px; font-size: 0.78rem; font-weight: 600;">Nonaktif</span>
                @endif
            </td>
            <td>{{ $p->is_bestseller ? 'Ya' : '—' }}</td>
            <td>
                <div style="display: flex; gap: 6px;">
                    <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline">Edit</a>
                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline" style="color: #DC2626; border-color: #FCA5A5;">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align: center; padding: 32px; color: var(--text-light);">Tidak ada produk ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="pagination" style="margin-top: 20px;">
    {{ $products->links('pagination') }}
</div>
@endsection
