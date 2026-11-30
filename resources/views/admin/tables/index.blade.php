@extends('layouts.admin')
@section('title', 'Manajemen Meja & QR Code - Admin')
@section('content')
<div class="admin-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px;">
    <div>
        <h1><x-icon name="qr" :size="24" /> Manajemen Meja & QR Code</h1>
        <p style="color: var(--text-light); margin-top: 4px;">Kelola nomor meja, token akses unik, dan cetak barcode standee.</p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('admin.tables.print') }}" target="_blank" class="btn btn-outline" style="background: #fff;">
            <x-icon name="print" :size="16" /> Cetak Semua QR Meja
        </a>
        <a href="{{ route('admin.tables.create') }}" class="btn btn-primary">
            + Tambah Meja Baru
        </a>
    </div>
</div>

<div style="background: var(--white); border-radius: 12px; box-shadow: var(--shadow);" class="admin-table-wrap">
    <table class="admin-table" style="width: 100%;">
        <thead>
            <tr>
                <th>No Meja</th>
                <th>Nama / Label</th>
                <th>Token Unik</th>
                <th>Status</th>
                <th>Riwayat Pesanan</th>
                <th>URL Akses</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($tables as $table)
        <tr>
            <td>
                <span class="badge" style="background: #EFE6DD; color: #6F4E37; font-weight: 700; font-size: 0.95rem; padding: 6px 12px;">
                    <x-icon name="chair" :size="15" /> Meja {{ $table->table_number }}
                </span>
            </td>
            <td>
                <strong>{{ $table->name }}</strong>
                @if($table->description)
                    <div style="font-size: 0.8rem; color: var(--text-light);">{{ $table->description }}</div>
                @endif
            </td>
            <td>
                <code style="background: #F3F4F6; padding: 3px 8px; border-radius: 4px; font-size: 0.8rem; color: #4B5563;">
                    {{ $table->token }}
                </code>
            </td>
            <td>
                @if($table->is_active)
                    <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600;">
                        <x-icon name="check" :size="13" /> Aktif
                    </span>
                @else
                    <span style="background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 600;">
                        <x-icon name="close" :size="13" /> Nonaktif
                    </span>
                @endif
            </td>
            <td>
                <span style="font-weight: 600; color: #374151;">{{ $table->orders_count }} Pesanan</span>
            </td>
            <td>
                <a href="{{ url('/menu?table=' . $table->token) }}" target="_blank" style="font-size: 0.82rem; color: #6F4E37; text-decoration: underline;">
                    Buka Menu Meja ↗
                </a>
            </td>
            <td>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <form action="{{ route('admin.tables.toggle', $table) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline" title="{{ $table->is_active ? 'Nonaktifkan Meja' : 'Aktifkan Meja' }}">
                            {{ $table->is_active ? 'Matikan' : 'Aktifkan' }}
                        </button>
                    </form>

                    <form action="{{ route('admin.tables.regenerate', $table) }}" method="POST" style="display:inline;" onsubmit="return confirm('Regenerasi token akan mengubah QR Code meja ini. Lanjutkan?')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline" title="Ganti Token QR">
                            <x-icon name="refresh" :size="14" /> Token
                        </button>
                    </form>

                    <a href="{{ route('admin.tables.print', ['table_id' => $table->id]) }}" target="_blank" class="btn btn-sm btn-outline" title="Cetak Standee Meja Ini">
                        <x-icon name="print" :size="14" /> Cetak
                    </a>

                    <a href="{{ route('admin.tables.edit', $table) }}" class="btn btn-sm btn-outline">
                        Edit
                    </a>

                    @if($table->orders_count == 0)
                    <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus meja ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline" style="color: #DC2626; border-color: #FCA5A5;">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" style="text-align: center; padding: 32px; color: var(--text-light);">
                Belum ada data meja.
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
