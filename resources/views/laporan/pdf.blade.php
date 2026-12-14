<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 4px 6px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Peralatan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Peminjam</th><th>Kode</th><th>Peralatan</th><th>Jumlah</th>
                <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaksi as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $t->user->name }}</td>
                    <td>{{ $t->peralatan->kode_alat }}</td>
                    <td>{{ $t->peralatan->nama_alat }}</td>
                    <td>{{ $t->jumlah }}</td>
                    <td>{{ $t->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $t->tanggal_kembali?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $t->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
