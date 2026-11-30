<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Angsuran KoperasiKu</title>
    <style>
        body { font-family: sans-serif; font-size: 9px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 5px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>KOPERASIKU</h2>
    <p>LAPORAN ANGSURAN PINJAMAN</p>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Jatuh Tempo</th><th>Anggota</th>
                <th>Angsuran Ke</th><th>Pokok</th><th>Bunga</th>
                <th>Total Tagihan</th><th>Total Dibayar</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->jatuh_tempo }}</td>
                    <td>{{ $item->pinjaman?->anggota?->nama ?? '-' }}</td>
                    <td>{{ $item->angsuran_ke }}</td>
                    <td>Rp {{ number_format($item->pokok ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->bunga ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_tagihan ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->total_dibayar ?? 0, 0, ',', '.') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $item->status)) }}</td>
                </tr>
            @empty
                <tr><td colspan="9">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align:right; margin-top:30px;">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </p>
</body>
</html>