<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
.header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 12px; }
h2 { margin-bottom: 4px; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
td { padding: 9px 5px; border-bottom: 1px solid #ddd; }
.total { font-size: 17px; font-weight: bold; }
.footer { margin-top: 45px; text-align: right; }
</style>
</head>
<body>
<div class="header">
    <h2>KOPERASIKU</h2>
    <p>KWITANSI PEMBAYARAN ANGSURAN</p>
</div>

<table>
<tr><td>Kode Kwitansi</td><td>: {{ $pembayaran->kode_kwitansi }}</td></tr>
<tr><td>Tanggal Pembayaran</td><td>: {{ $pembayaran->tanggal_bayar->format('d-m-Y') }}</td></tr>
<tr><td>Nama Anggota</td><td>: {{ $pembayaran->angsuran->pinjaman->anggota->nama ?? '-' }}</td></tr>
<tr><td>Nomor Pinjaman</td><td>: {{ $pembayaran->angsuran->pinjaman_id }}</td></tr>
<tr><td>Angsuran Ke</td><td>: {{ $pembayaran->angsuran->angsuran_ke }}</td></tr>
<tr><td>Pokok Dibayar</td><td>: Rp {{ number_format($pembayaran->pokok_dibayar, 0, ',', '.') }}</td></tr>
<tr><td>Bunga Dibayar</td><td>: Rp {{ number_format($pembayaran->bunga_dibayar, 0, ',', '.') }}</td></tr>
<tr class="total"><td>Total Pembayaran</td><td>: Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td></tr>
<tr><td>Petugas</td><td>: {{ $pembayaran->user->name ?? '-' }}</td></tr>
<tr><td>Catatan</td><td>: {{ $pembayaran->catatan ?? '-' }}</td></tr>
</table>

<div class="footer">
    <p>Petugas Koperasi,</p><br><br>
    <p>________________________</p>
</div>
</body>
</html>