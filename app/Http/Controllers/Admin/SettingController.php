<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function index()
    {
        $serverKey = config('midtrans.server_key');
        $hasMidtransServerKey = !empty($serverKey) && !str_contains($serverKey, 'XXXXXXXXXXXXXXXXXXXXXXXX');
        $clientKey = config('midtrans.client_key');
        $hasMidtransClientKey = !empty($clientKey) && !str_contains($clientKey, 'XXXXXXXXXXXXXXXXXXXXXXXX');

        $systemInfo = [
            'app_name'        => config('app.name'),
            'app_env'         => config('app.env'),
            'app_debug'       => config('app.debug') ? 'Enabled' : 'Disabled',
            'app_url'         => config('app.url'),
            'db_connection'   => config('database.default'),
            'php_version'     => PHP_VERSION,
            'laravel_version' => app()->version(),
            'midtrans_mode'   => config('midtrans.is_production') ? 'Production' : 'Sandbox',
            'midtrans_ready'  => $hasMidtransServerKey && $hasMidtransClientKey,
            'server_key_hint' => $hasMidtransServerKey ? substr($serverKey, 0, 8) . '...' . substr($serverKey, -4) : 'Belum diatur (Perlu diisi di .env)',
            'client_key_hint' => $hasMidtransClientKey ? substr($clientKey, 0, 8) . '...' . substr($clientKey, -4) : 'Belum diatur (Perlu diisi di .env)',
        ];

        return view('admin.settings.index', compact('systemInfo'));
    }
}
