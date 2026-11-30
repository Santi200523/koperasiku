@extends('layouts.koperasi')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Laporan Angsuran</h4>

    <form method="GET" action="{{ route('laporan.angsuran') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Tanggal Mulai</label>
            <input type="date" name="mulai" class="form-control" value="{{ $mulai }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tanggal Akhir</label>
            <input type="date" name="akhir" class="form-control" value="{{ $akhir }}">
        </div>
        <div class="col-md-4 d-flex align-items-end gap-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('laporan.angsuran') }}" class="btn btn-secondary">Reset</a>
            <a href="{{ route('laporan.angsuran.pdf', request()->query()) }}" class="btn btn-danger">PDF</a>
        </div>
    </form>

    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card p-3">
                <small>Total Tagihan</small>
                <h5>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h5>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <small>Total Dibayar</small>
                <h5>Rp {{ number_format($totalBayar, 0, ',', '.') }}</h5>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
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
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data angsuran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection