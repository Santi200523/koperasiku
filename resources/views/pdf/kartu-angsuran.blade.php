<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
h2, h3 { text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { border: 1px solid #777; padding: 7px; text-align: center; }
.info td { border: none; text-align: left; }
th { background: #eeeeee; }
</style>
</head>
<body>
<h2>KOPERASIKU</h2>
<h3>KARTU ANGSURAN PINJAMAN</h3>

<table class="info">
<tr><td>Nama Anggota</td><td>: {{ $pinjaman->anggota->nama ?? '-' }}</td></tr>
<tr><td>Nomor Anggota</td><td>: {{ $pinjaman->anggota->nomor_anggota ?? '-' }}</td></tr>
<tr><td>Nomor Pinjaman</td><td>: {{ $pinjaman->id }}</td></tr>
<tr><td>Jumlah Pinjaman</td><td>: Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td></tr>
<tr><td>Tenor</td><td>: {{ $pinjaman->tenor }} bulan</td></tr>
<tr><td>Status Pinjaman</td><td>: {{ ucfirst($pinjaman->status) }}</td></tr>
</table>

<table>
<thead>
<tr>
<th>Ke</th>
<th>Jatuh Tempo</th>
<th>Tagihan</th>
<th>Sudah Dibayar</th>
<th>Sisa</th>
<th>Status</th>
</tr>
</thead>
<tbody>
@forelse($pinjaman->angsurans as $angsuran)
<tr>
<td>{{ $angsuran->angsuran_ke }}</td>
<td>{{ $angsuran->jatuh_tempo ? $angsuran->jatuh_tempo->format('d-m-Y') : '-' }}</td>
<td>Rp {{ number_format($angsuran->jumlah_tagihan, 0, ',', '.') }}</td>
<td>Rp {{ number_format($angsuran->jumlah_bayar, 0, ',', '.') }}</td>
<td>Rp {{ number_format(max(0, $angsuran->jumlah_tagihan - $angsuran->jumlah_bayar), 0, ',', '.') }}</td>
<td>{{ ucfirst(str_replace('_', ' ', $angsuran->status)) }}</td>
</tr>
@empty
<tr><td colspan="6">Belum ada data angsuran.</td></tr>
@endforelse
</tbody>
</table>
</body>
</html>