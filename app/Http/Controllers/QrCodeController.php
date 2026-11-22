<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    /**
     * Halaman QR Code untuk 6 meja restoran.
     * Gunakan untuk print dan tempel di meja.
     */
    public function index(Request $request)
    {
        $currentUrl = url('/');
        $baseUrl = $request->query('base_url', $currentUrl);
        $baseUrl = rtrim($baseUrl, '/');

        $tables = collect(range(1, 6))->map(function ($num) use ($baseUrl) {
            $url = $baseUrl . '/menu?table=' . $num;
            return [
                'number' => $num,
                'url'    => $url,
            ];
        });

        $localIp = '192.168.0.112';

        return view('qr-codes', compact('tables', 'baseUrl', 'currentUrl', 'localIp'));
    }
}
