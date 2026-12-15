<!DOCTYPE html>
<html>
<head>
    <title>Laporan Campaign Iklan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 0; }
        p { text-align: center; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Laporan Data Campaign Iklan</h2>
    <p>Tanggal cetak: {{ date('d-m-Y') }}</p>

    <table>
        <tr>
            <th>No</th>
            <th>ID Campaign</th>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Platform</th>
            <th>Durasi</th>
            <th>Biaya</th>
        </tr>
        @foreach ($campaigns as $item)
        @php
            // gambar diubah ke base64 supaya bisa tampil di pdf
            $path = Storage::disk('public')->path($item->gambar);
            if (!$item->gambar || !file_exists($path)) {
                $path = public_path('images/no-image.png');
            }
            $gambar = 'data:' . mime_content_type($path) . ';base64,' . base64_encode(file_get_contents($path));
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->id_campaign }}</td>
            <td><img src="{{ $gambar }}" width="70"></td>
            <td>{{ $item->nama_produk }}</td>
            <td>{{ $item->platform }}</td>
            <td>{{ $item->durasi }} hari</td>
            <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr>
            <th colspan="6">Total Biaya</th>
            <th>Rp {{ number_format($campaigns->sum('biaya'), 0, ',', '.') }}</th>
        </tr>
    </table>
</body>
</html>
