<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Simpanan KoperasiKu</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 6px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>KOPERASIKU</h2>
    <p>LAPORAN SIMPANAN ANGGOTA</p>

    <table>
        <thead>
            <tr>
                <th>No</th><th>ID Transaksi</th><th>Tanggal</th>
                <th>No Anggota</th><th>Nama Anggota</th>
                <th>Jenis</th><th>Nominal</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->tanggal_transaksi }}</td>
                    <td>{{ $item->anggota?->no_anggota ?? '-' }}</td>
                    <td>{{ $item->anggota?->nama ?? '-' }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>Rp {{ number_format($item->nominal ?? 0, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align:right; margin-top:30px;">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>
</body>
</html>