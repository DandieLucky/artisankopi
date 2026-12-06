@extends('layouts.admin')
@section('title', 'Pengaturan Kedai & Sistem - Admin')
@section('content')
<div class="admin-header" style="margin-bottom: 24px;">
    <h1><x-icon name="gear" :size="24" /> Pengaturan Kedai & Sistem</h1>
    <p style="color: var(--text-light); margin-top: 4px;">Konfigurasi operasional kedai, payment gateway Midtrans, dan parameter deployment.</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
    {{-- Midtrans Gateway Status --}}
    <div style="background: var(--white); padding: 24px; border-radius: 12px; box-shadow: var(--shadow);">
        <h3 style="margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 8px;">Payment Gateway Midtrans</h3>

        <div style="margin-bottom: 14px;">
            <label style="font-size: 0.85rem; color: #666; display: block;">Status Kesiapan Gateway:</label>
            @if($systemInfo['midtrans_ready'])
                <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 600;">
                    <span style="display:inline-flex;align-items:center;gap:6px;"><x-icon name="check" :size="15" /> Siap Digunakan (Sandbox Key Aktif)</span>
                </span>
            @else
                <span style="background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 600;">
                    Mode Simulasi Demo (Key Belum Terpasang)
                </span>
            @endif
        </div>

        <div style="margin-bottom: 12px;">
            <label style="font-size: 0.85rem; color: #666; display: block;">Mode Transaksi:</label>
            <strong>{{ $systemInfo['midtrans_mode'] }}</strong>
        </div>

        <div style="margin-bottom: 12px;">
            <label style="font-size: 0.85rem; color: #666; display: block;">Server Key Terdaftar:</label>
            <code>{{ $systemInfo['server_key_hint'] }}</code>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="font-size: 0.85rem; color: #666; display: block;">Client Key Terdaftar:</label>
            <code>{{ $systemInfo['client_key_hint'] }}</code>
        </div>

        <div style="background: #F9F6F0; padding: 12px; border-radius: 8px; font-size: 0.85rem; color: #8A5A3B;">
            <x-icon name="info" :size="15" /> <strong>Tips Sandbox:</strong> Kunci Midtrans diatur melalui environment variable (<code>.env</code> untuk lokal, atau Environment Variables di Render Dashboard).
        </div>
    </div>

    {{-- Info Lingkungan Sistem & Database --}}
    <div style="background: var(--white); padding: 24px; border-radius: 12px; box-shadow: var(--shadow);">
        <h3 style="margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 8px;">Parameter Sistem & Database</h3>

        <table style="width: 100%; font-size: 0.9rem;">
            <tr style="border-bottom: 1px solid #f4f4f4;">
                <td style="padding: 8px 0; color: #666;">Nama Aplikasi:</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $systemInfo['app_name'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #f4f4f4;">
                <td style="padding: 8px 0; color: #666;">Environment:</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $systemInfo['app_env'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #f4f4f4;">
                <td style="padding: 8px 0; color: #666;">Debug Mode:</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $systemInfo['app_debug'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #f4f4f4;">
                <td style="padding: 8px 0; color: #666;">Database Driver:</td>
                <td style="padding: 8px 0; font-weight: 600;">
                    <span class="badge" style="background: #EFE6DD; color: #8A5A3B;">{{ strtoupper($systemInfo['db_connection']) }}</span>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #f4f4f4;">
                <td style="padding: 8px 0; color: #666;">Versi PHP:</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $systemInfo['php_version'] }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #666;">Versi Laravel:</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $systemInfo['laravel_version'] }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection
