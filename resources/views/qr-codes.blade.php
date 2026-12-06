<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Meja Restoran - Artisan Kopi</title>
    <style>
        :root {
            --primary: #241C18;
            --accent: #8A5A3B;
            --cream: #F6F4F1;
            --warm-gray: #ECE8E3;
            --white: #FFFFFF;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', system-ui, sans-serif;
            background: var(--cream);
            color: var(--primary);
            padding: 24px 16px;
        }
        .header-section {
            max-width: 1000px;
            margin: 0 auto 28px;
            text-align: center;
        }
        .header-section h1 {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', system-ui, sans-serif;
            font-size: 2.2rem;
            color: var(--primary);
            margin-bottom: 8px;
        }
        .header-section p {
            color: #666;
            font-size: 0.95rem;
            max-width: 600px;
            margin: 0 auto 16px;
        }
        .toolbar {
            display: flex;
            gap: 12px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        .btn-primary:hover {
            background: #33281F;
        }
        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1.5px solid var(--accent);
        }
        .btn-outline:hover {
            background: var(--warm-gray);
        }
        .url-box {
            background: white;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: inline-flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 20px;
            font-size: 0.88rem;
        }
        .url-box select {
            padding: 6px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: inherit;
        }

        /* Standee Grid */
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            max-width: 1060px;
            margin: 0 auto;
        }
        .standee-card {
            background: var(--white);
            border: 2px solid var(--accent);
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(60,36,21,0.08);
            padding: 28px 20px 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
            page-break-inside: avoid;
        }
        .standee-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
        }
        .standee-brand {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', system-ui, sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 12px;
        }
        .standee-brand span { color: var(--accent); }
        .table-pill {
            background: var(--primary);
            color: var(--accent);
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', system-ui, sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            padding: 6px 28px;
            border-radius: 24px;
            margin-bottom: 16px;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(60,36,21,0.15);
        }
        .qr-wrapper {
            background: white;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid var(--warm-gray);
            margin-bottom: 14px;
        }
        .qr-wrapper img {
            width: 180px;
            height: 180px;
            display: block;
        }
        .scan-instruction {
            font-size: 0.85rem;
            color: #555;
            font-weight: 500;
            margin-bottom: 12px;
            line-height: 1.4;
        }
        .target-url {
            font-size: 0.72rem;
            color: #888;
            background: var(--warm-gray);
            padding: 4px 8px;
            border-radius: 4px;
            word-break: break-all;
            margin-bottom: 14px;
            width: 100%;
        }
        .card-actions {
            display: flex;
            gap: 8px;
            width: 100%;
        }
        .card-actions a {
            flex: 1;
            padding: 8px 0;
            font-size: 0.82rem;
            text-align: center;
        }

        /* Print Settings */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .header-section, .toolbar, .url-box, .card-actions, .target-url {
                display: none !important;
            }
            .qr-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
                max-width: 100%;
            }
            .standee-card {
                box-shadow: none;
                border: 2px solid #333;
                padding: 24px 16px;
            }
            .qr-wrapper img {
                width: 160px;
                height: 160px;
            }
        }

        /* Mobile Responsive */
        @media (max-width: 860px) {
            .qr-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
        }
        @media (max-width: 520px) {
            .qr-grid { grid-template-columns: 1fr; }
            .header-section h1 { font-size: 1.7rem; }
        }
    </style>
</head>
<body>

    <div class="header-section">
        <div style="margin-bottom: 12px;">
            <a href="{{ route('menu') }}" class="btn btn-outline" style="font-size: 0.85rem; padding: 6px 14px;">← Kembali ke Menu</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline" style="font-size: 0.85rem; padding: 6px 14px; display:inline-flex; align-items:center; gap:6px;"><x-icon name="gear" :size="15" /> Admin Dashboard</a>
        </div>
        <h1><x-icon name="qr" :size="22" /> QR Code 6 Meja Restoran</h1>
        <p>Setiap meja memiliki kode QR unik. Pelanggan cukup scan dengan kamera HP untuk langsung memesan ke mejanya masing-masing tanpa perlu mengetik nomor meja.</p>
        
        <div class="toolbar">
            <button onclick="window.print()" class="btn btn-primary">
                <x-icon name="print" :size="16" /> Cetak Standee Meja (Print / PDF)
            </button>
        </div>

        <div class="url-box">
            <span><x-icon name="globe" :size="15" /> Mode Host URL QR:</span>
            <select id="hostSelector" onchange="changeHost(this.value)">
                <option value="{{ $currentUrl }}" {{ $baseUrl == $currentUrl ? 'selected' : '' }}>
                    Localhost ({{ $currentUrl }})
                </option>
                <option value="http://{{ $localIp }}:8000" {{ str_contains($baseUrl, $localIp) ? 'selected' : '' }}>
                    Wi-Fi Local IP (http://{{ $localIp }}:8000) - Untuk Scan HP Nyata
                </option>
                <option value="http://{{ $localIp }}/tes-laravel/public">
                    Wi-Fi Laragon Apache (http://{{ $localIp }}/tes-laravel/public)
                </option>
            </select>
        </div>
    </div>

    <div class="qr-grid">
        @foreach($tables as $table)
        <div class="standee-card">
            <div class="standee-brand"><x-icon name="cup" :size="22" /> Artisan<span>Kopi</span></div>
            <div class="table-pill">MEJA 0{{ $table['number'] }}</div>
            
            <div class="qr-wrapper">
                <img 
                    src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($table['url']) }}&bgcolor=FFFFFF&color=3C2415&margin=12"
                    alt="QR Meja {{ $table['number'] }}"
                    loading="lazy"
                >
            </div>

            <p class="scan-instruction">
                <x-icon name="qr" :size="16" /> <strong>Scan untuk Pesan Menu</strong><br>
                Arahkan kamera HP Anda ke barcode ini
            </p>

            <div class="target-url">{{ $table['url'] }}</div>

            <div class="card-actions">
                <a href="{{ $table['url'] }}" target="_blank" class="btn btn-primary">
                    Buka Menu Meja {{ $table['number'] }} ↗
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <script>
    function changeHost(val) {
        window.location.href = '{{ route("qr.index") }}?base_url=' + encodeURIComponent(val);
    }
    </script>
</body>
</html>
