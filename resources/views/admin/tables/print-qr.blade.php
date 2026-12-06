<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Standee Meja - Artisan Kopi</title>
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
            color: var(--white);
        }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }
        .btn:hover { opacity: 0.9; transform: translateY(-1px); }

        .url-box {
            background: var(--white);
            padding: 12px 20px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            margin-bottom: 24px;
            border: 1px solid var(--warm-gray);
        }
        .url-box select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-family: monospace;
            font-size: 0.85rem;
        }

        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .standee-card {
            background: var(--white);
            border-radius: 20px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(60,36,21,0.08);
            border: 1px solid var(--warm-gray);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            page-break-inside: avoid;
        }
        .standee-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
            border-radius: 20px 20px 0 0;
        }
        .standee-brand {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'Helvetica Neue', system-ui, sans-serif;
            font-size: 1.2rem;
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
            padding: 14px;
            border-radius: 12px;
            border: 1px solid var(--warm-gray);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            padding: 6px 10px;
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

        @media print {
            body { background: white; padding: 0; }
            .header-section, .toolbar, .url-box, .card-actions, .target-url { display: none !important; }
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
        }
    </style>
</head>
<body>

    <div class="header-section">
        <div style="margin-bottom: 12px;">
            <a href="{{ route('admin.tables.index') }}" class="btn btn-outline" style="font-size: 0.85rem; padding: 6px 14px;">← Kembali ke Kelola Meja</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline" style="font-size: 0.85rem; padding: 6px 14px; display:inline-flex; align-items:center; gap:6px;"><x-icon name="chart" :size="15" /> Dashboard</a>
        </div>
        <h1><x-icon name="qr" :size="22" /> Cetak Barcode QR Meja</h1>
        <p>Setiap meja memiliki token identitas dinamis yang unik dan aman dari database. Cetak lembar standee ini untuk diletakkan di setiap meja kopi.</p>

        <div class="toolbar">
            <button onclick="window.print()" class="btn btn-primary">
                <x-icon name="print" :size="16" /> Cetak Lembar Standee (Print / PDF)
            </button>
        </div>

        <div class="url-box">
            <span><x-icon name="globe" :size="15" /> Domain Host QR:</span>
            <input type="text" id="customHost" value="{{ $baseUrl }}" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #ccc; width: 280px;" onchange="updateBaseUrl(this.value)">
            <button type="button" class="btn btn-sm btn-outline" onclick="updateBaseUrl(document.getElementById('customHost').value)">Terapkan</button>
        </div>
    </div>

    <div class="qr-grid">
        @foreach($tables as $t)
        <div class="standee-card">
            <div class="standee-brand"><x-icon name="cup" :size="22" /> Artisan<span>Kopi</span></div>
            <div class="table-pill">MEJA {{ $t['number'] }}</div>

            <div class="qr-wrapper">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode($t['url']) }}&bgcolor=FFFFFF&color=3C2415&margin=10"
                    alt="QR Meja {{ $t['number'] }}"
                    loading="lazy"
                >
            </div>

            <p class="scan-instruction">
                <x-icon name="qr" :size="16" /> <strong>Scan untuk Pesan Menu</strong><br>
                Arahkan kamera smartphone ke barcode ini
            </p>

            <div class="target-url">{{ $t['url'] }}</div>

            @if(!$t['is_active'])
            <div style="background:#FEF2F2;color:#991B1B;border:1px solid #FECACA;border-radius:8px;padding:8px 12px;font-size:0.82rem;margin-top:8px;">
                Meja sedang nonaktif — QR ini tidak bisa dipakai sampai diaktifkan lagi.
            </div>
            @elseif($t['is_stale'])
            <div style="background:#FFFBEB;color:#92400E;border:1px solid #FDE68A;border-radius:8px;padding:8px 12px;font-size:0.82rem;margin-top:8px;">
                Token meja ini baru diubah. Standee lama sudah tidak berlaku — pastikan cetakan di meja memakai QR dari lembar ini.
            </div>
            @endif

            <div class="card-actions">
                <a href="{{ $t['url'] }}" target="_blank" class="btn btn-primary">
                    Uji Buka Menu Meja ↗
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <script>
    function updateBaseUrl(val) {
        val = val.trim().replace(/\/$/, '');
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('base_url', val);
        window.location.href = currentUrl.toString();
    }
    </script>
</body>
</html>
