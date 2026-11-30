<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
h2, h3, p { text-align: center; margin: 4px 0; }
hr { margin: 15px 0; }
.summary { width: 100%; margin: 15px 0; }
.summary td { padding: 7px; border: 1px solid #bbb; }
table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
table.data th, table.data td { border: 1px solid #777; padding: 6px; }
table.data th { background: #e8eef7; }
.section { margin-top: 22px; font-size: 13px; font-weight: bold; }
</style>
</head>
<body>

<h2>KOPERASIKU</h2>
<h3>LAPORAN PINJAMAN DAN TUNGGAKAN</h3>
<p>
Periode:
{{ $mulai ? \Carbon\Carbon::parse($mulai)->format('d-m-Y') : 'Semua tanggal' }}
sampai
{{ $akhir ? \Carbon\Carbon::parse($akhir)->format('d-m-Y') : 'Sekarang' }}
</p>

<hr>

<table class="summary">
<tr>
<td><strong>Total Pinjaman Disetujui</strong><br>Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</td>
<td><strong>Total Tagihan</strong><br>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</td>
<td><strong>Pembayaran Diterima</strong><br>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</td>
<td><strong>Sisa Tagihan</strong><br>Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</td>
</tr>
</table>

<div class="section">A. DAFTAR PINJAMAN DISETUJUI</div>
<table class="data">
<thead>
<tr>
<th>No.</th>
<th>Anggota</th>
<th>Tanggal</th>
<th>Jumlah Pinjaman</th>
<th>Bunga (%)</th>
<th>Tenor</th>
<th>Status</th>
</tr>
</thead>
<tbody>
@forelse($pinjamans as $pinjaman)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $pinjaman->anggota->nama ?? '-' }}</td>
<td>{{ $pinjaman->created_at?->format('d-m-Y') ?? '-' }}</td>
<td>Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
<td>{{ number_format($pinjaman->bunga, 2, ',', '.') }}%</td>
<td>{{ $pinjaman->tenor }} bulan</td>
<td>{{ ucfirst($pinjaman->status) }}</td>
</tr>
@empty
<tr><td colspan="7">Tidak ada data pinjaman.</td></tr>
@endforelse
</tbody>
</table>

<div class="section">B. DAFTAR ANGSURAN MENUNGGAK</div>
<table class="data">
<thead>
<tr>
<th>No.</th>
<th>Anggota</th>
<th>Angsuran</th>
<th>Jatuh Tempo</th>
<th>Tagihan</th>
<th>Dibayar</th>
<th>Sisa Tunggakan</th>
</tr>
</thead>
<tbody>
@forelse($tunggakan as $item)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
<td>Ke-{{ $item->angsuran_ke }}</td>
<td>{{ $item->jatuh_tempo?->format('d-m-Y') ?? '-' }}</td>
<td>Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
<td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
<td>Rp {{ number_format(max(0, $item->jumlah_tagihan - $item->jumlah_bayar), 0, ',', '.') }}</td>
</tr>
@empty
<tr><td colspan="7">Tidak ada tunggakan.</td></tr>
@endforelse
</tbody>
</table>


<div class="section">C. DAFTAR ANGSURAN BELUM LUNAS</div>
<table class="data">
<thead>
<tr>
<th>No.</th>
<th>Anggota</th>
<th>Angsuran</th>
<th>Jatuh Tempo</th>
<th>Tagihan</th>
<th>Dibayar</th>
<th>Sisa Tagihan</th>
<th>Keterangan</th>
</tr>
</thead>
<tbody>
@forelse($belumLunas as $item)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
<td>Ke-{{ $item->angsuran_ke }}</td>
<td>{{ $item->jatuh_tempo?->format('d-m-Y') ?? '-' }}</td>
<td>Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
<td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
<td>Rp {{ number_format(max(0, $item->jumlah_tagihan - $item->jumlah_bayar), 0, ',', '.') }}</td>
<td>
@if($item->jatuh_tempo && $item->jatuh_tempo->format('Y-m-d') < now()->format('Y-m-d'))
Menunggak
@else
Belum Jatuh Tempo
@endif
</td>
</tr>
@empty
<tr><td colspan="8">Semua angsuran sudah lunas.</td></tr>
@endforelse
</tbody>
</table>
<br><br>
<p style="text-align:right;">Dicetak pada {{ now()->format('d-m-Y H:i') }}</p>

</body>
</html>