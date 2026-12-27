<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR {{ $plant->nama_tanaman }} — Desa Hijau Sukajaya</title>
    <style>
        body { font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; background: #f0fdf4; color: #111827; margin: 0; padding: 24px 16px; }
        .card { max-width: 420px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 24px; text-align: center; box-shadow: 0 1px 3px rgba(0, 0, 0, .1); }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .meta { margin: 0; color: #6b7280; font-size: 13px; }
        .qr { width: 260px; height: 260px; margin: 16px auto 8px; }
        .qr svg { width: 100%; height: 100%; }
        .url { font-size: 12px; color: #4b5563; word-break: break-all; margin: 0 0 16px; }
        .btn { display: inline-block; margin: 4px; padding: 10px 16px; border-radius: 999px; background: #166534; color: #fff; text-decoration: none; font-size: 14px; font-weight: 600; }
        .btn.alt { background: #fff; color: #166534; border: 1px solid #166534; }
        .back { display: block; margin-top: 16px; font-size: 13px; color: #166534; }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ $plant->nama_tanaman }}</h1>
        <p class="meta">{{ $plant->kategori }} &middot; {{ $plant->status }}</p>

        <div class="qr">{!! $qr->svgInline($plant, 8) !!}</div>
        <p class="url">{{ $qr->url($plant) }}</p>

        <a class="btn" href="{{ route('admin.qr.png', $plant) }}">Unduh PNG</a>
        <a class="btn alt" href="{{ route('admin.qr.svg', $plant) }}">Unduh SVG</a>
        <a class="back" href="{{ url('/admin/plants') }}">&larr; Kembali ke daftar tanaman</a>
    </div>
</body>
</html>
