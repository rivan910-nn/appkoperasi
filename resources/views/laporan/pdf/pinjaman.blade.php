<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pinjaman KoperasiKu</title>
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
    <p>LAPORAN PINJAMAN ANGGOTA</p>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Anggota</th>
                <th>Pengajuan</th><th>Disetujui</th><th>Tenor</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->created_at?->format('d-m-Y') }}</td>
                    <td>{{ $item->anggota?->nama ?? '-' }}</td>
                    <td>Rp {{ number_format($item->jumlah_pengajuan ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->jumlah_disetujui ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $item->tenor_bulan ?? 0 }} bulan</td>
                    <td>{{ ucfirst($item->status ?? '-') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align:right; margin-top:30px;">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>
</body>
</html>