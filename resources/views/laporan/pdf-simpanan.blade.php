<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Simpanan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h2, p { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #333; padding: 7px; }
        th { background: #dbeafe; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h2>LAPORAN SIMPANAN KOPERASI</h2>
    <p>Periode: {{ $mulai ?: 'Semua tanggal' }} sampai {{ $akhir ?: 'Sekarang' }}</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Transaksi</th>
                <th>Nama Anggota</th>
                <th>Jenis Simpanan</th>
                <th>Nominal</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($simpanans as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_transaksi ?? '-' }}</td>
                    <td>{{ $item->anggota->nama ?? '-' }}</td>
                    <td>{{ $item->jenis_simpanan }}</td>
                    <td class="right">Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    <td>{{ $item->tanggal?->format('d-m-Y') }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center">Belum ada data simpanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
