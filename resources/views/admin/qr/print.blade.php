<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR Semua Tanaman — Desa Hijau Sukajaya</title>
    <style>
        @page { margin: 12mm; }
        body { font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; margin: 0; padding: 16px; background: #fff; color: #111827; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .info { font-size: 12px; color: #4b5563; margin: 0 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        @media (min-width: 700px) { .grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        .card { border: 1px solid #d1d5db; border-radius: 12px; padding: 10px; text-align: center; break-inside: avoid; page-break-inside: avoid; }
        .card .qr { width: 150px; height: 150px; margin: 0 auto; }
        .card .qr svg { width: 100%; height: 100%; }
        .card h2 { font-size: 13px; margin: 6px 0 0; }
        .card p { font-size: 9px; color: #6b7280; margin: 2px 0 0; word-break: break-all; }
        .no-print { margin-bottom: 12px; }
        .no-print a, .no-print button { display: inline-block; margin-right: 8px; padding: 8px 14px; border-radius: 999px; border: 0; background: #166534; color: #fff; font-weight: 600; font-size: 13px; text-decoration: none; cursor: pointer; }
        .no-print a.alt { background: #fff; color: #166534; border: 1px solid #166534; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" onclick="window.print()">Cetak halaman ini</button>
        <a class="alt" href="{{ route('admin.qr.zip') }}">Unduh semua QR (ZIP)</a>
        <a class="alt" href="{{ url('/admin/plants') }}">Kembali ke admin</a>
    </div>

    <h1>QR Code Tanaman — Desa Hijau Sukajaya</h1>
    <p class="info">
        Total {{ $plants->count() }} tanaman &middot; Base URL: {{ rtrim((string) config('app.url'), '/') }} &middot;
        Setiap QR mengarah ke halaman detail tanaman.
    </p>

    @if ($plants->isEmpty())
        <p>Belum ada data tanaman.</p>
    @else
        <div class="grid">
            @foreach ($plants as $plant)
                <div class="card">
                    <div class="qr">{!! $qr->svgInline($plant, 5) !!}</div>
                    <h2>{{ $plant->nama_tanaman }}</h2>
                    <p>{{ $qr->url($plant) }}</p>
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>
