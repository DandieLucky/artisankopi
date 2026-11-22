@extends('layouts.admin')
@section('title', 'Tambah Meja Baru - Admin')
@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin.tables.index') }}" class="btn btn-sm btn-outline">← Kembali ke Daftar Meja</a>
    </div>

    <div style="background: var(--white); padding: 32px; border-radius: 12px; box-shadow: var(--shadow);">
        <h2 style="margin-bottom: 20px;">Tambah Meja Baru</h2>

        <form action="{{ route('admin.tables.store') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="table_number" style="display: block; font-weight: 600; margin-bottom: 6px;">Nomor Meja *</label>
                <input type="text" name="table_number" id="table_number" class="form-control" value="{{ old('table_number') }}" required placeholder="Contoh: 7, 8, atau VIP-1">
                @error('table_number') <div style="color: red; font-size: 0.85rem; margin-top: 4px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px;">Nama / Area Meja</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Meja 7 (Outdoor / Bar)">
                @error('name') <div style="color: red; font-size: 0.85rem; margin-top: 4px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="description" style="display: block; font-weight: 600; margin-bottom: 6px;">Keterangan Tambahan</label>
                <textarea name="description" id="description" class="form-control" rows="2" placeholder="Kapasitas, lokasi colokan, dll.">{{ old('description') }}</textarea>
                @error('description') <div style="color: red; font-size: 0.85rem; margin-top: 4px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                    <span>Aktifkan meja ini sekarang (siap menerima pesanan)</span>
                </label>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Simpan Meja</button>
                <a href="{{ route('admin.tables.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
