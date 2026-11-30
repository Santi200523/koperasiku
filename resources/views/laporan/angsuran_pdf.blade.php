<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Angsuran</title>
    <style>
        body { font-family: Arial; font-size: 11px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 7px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>LAPORAN ANGSURAN KOPERASI</h2>
    <p>Periode: {{ $mulai ?: 'Semua tanggal' }} s/d {{ $akhir ?: 'Semua tanggal' }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Angsuran Ke</th>
                <th>Jatuh Tempo</th>
                <th>Tagihan</th>
                <th>Dibayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($angsurans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
                    <td>{{ $item->angsuran_ke }}</td>
                    <td>{{ $item->jatuh_tempo }}</td>
                    <td>Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data angsuran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p>Total Tagihan: Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
    <p>Total Dibayar: Rp {{ number_format($totalBayar, 0, ',', '.') }}</p>
</body>
</html>
