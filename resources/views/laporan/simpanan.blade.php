@extends('layouts.koperasi')

@section('title', 'Laporan Simpanan')
@section('content')
<div class="container-fluid">
    <h2 class="mb-3">Laporan Simpanan</h2>

    <form method="GET" class="card card-body mb-3">
        <div class="row">
            <div class="col-md-4">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $mulai }}">
            </div>
            <div class="col-md-4">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" value="{{ $akhir }}">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-primary">Filter</button>
                <a href="{{ route('laporan.simpanan') }}" class="btn btn-secondary">Reset</a>
                <a href="{{ route('laporan.simpanan.pdf', request()->query()) }}" class="btn btn-danger">PDF</a>
            </div>
        </div>
    </form>

    <div class="row mb-3">
        <div class="col-md-4"><div class="card bg-success text-white"><div class="card-body">Total Diterima<h4>Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</h4></div></div></div>
        <div class="col-md-4"><div class="card bg-warning"><div class="card-body">Total Menunggu<h4>Rp {{ number_format($totalMenunggu, 0, ',', '.') }}</h4></div></div></div>
        <div class="col-md-4"><div class="card bg-danger text-white"><div class="card-body">Total Ditolak<h4>Rp {{ number_format($totalDitolak, 0, ',', '.') }}</h4></div></div></div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th><th>Kode Transaksi</th><th>Nama Anggota</th>
                        <th>Jenis Simpanan</th><th>Nominal</th><th>Tanggal</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($simpanans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_transaksi ?? '-' }}</td>
                        <td>{{ $item->anggota->nama ?? '-' }}</td>
                        <td>{{ $item->jenis_simpanan }}</td>
                        <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        <td>{{ $item->tanggal?->format('d-m-Y') }}</td>
                        <td>{{ $item->status }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">Belum ada data simpanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
