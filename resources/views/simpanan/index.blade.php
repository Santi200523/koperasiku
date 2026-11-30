@extends('layouts.app')

@section('title', 'Data Simpanan')
@section('page-title', 'Data Simpanan')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h4>Rp {{ number_format($totalPokok, 0, ',', '.') }}</h4>
                <p>Simpanan Pokok</p>
            </div>
            <div class="icon"><i class="fas fa-coins"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h4>Rp {{ number_format($totalWajib, 0, ',', '.') }}</h4>
                <p>Simpanan Wajib</p>
            </div>
            <div class="icon"><i class="fas fa-wallet"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h4>Rp {{ number_format($totalSukarela, 0, ',', '.') }}</h4>
                <p>Simpanan Sukarela</p>
            </div>
            <div class="icon"><i class="fas fa-piggy-bank"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h4>Rp {{ number_format($totalSemua, 0, ',', '.') }}</h4>
                <p>Total Simpanan Disetujui</p>
            </div>
            <div class="icon"><i class="fas fa-chart-line"></i></div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Transaksi Simpanan</h3>
        <div class="card-tools">
            <a href="{{ route('simpanan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Simpanan
            </a>
        </div>
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('simpanan.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="q" class="form-control"
                        placeholder="Cari kode atau nama anggota..."
                        value="{{ request('q') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="jenis_simpanan" class="form-control">
                        <option value="">Semua Jenis Simpanan</option>
                        @foreach(['Pokok', 'Wajib', 'Sukarela'] as $jenis)
                            <option value="{{ $jenis }}" @selected(request('jenis_simpanan') == $jenis)>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-control">
                        <option value="">Semua Status</option>
                        @foreach(['Menunggu', 'Disetujui', 'Ditolak', 'Dibatalkan'] as $status)
                            <option value="{{ $status }}" @selected(request('status') == $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-info btn-block">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Transaksi</th>
                        <th>Anggota</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="min-width: 260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($simpanan as $item)
                        <tr>
                            <td>{{ $simpanan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->kode_transaksi ?? '-' }}</td>
                            <td>{{ $item->anggota->nama ?? '-' }}</td>
                            <td>{{ $item->jenis_simpanan }}</td>
                            <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td>{{ $item->tanggal?->format('d-m-Y') }}</td>
                            <td>
                                @if($item->status == 'Menunggu')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($item->status == 'Disetujui')
                                    <span class="badge badge-success">Disetujui</span>
                                @elseif($item->status == 'Ditolak')
                                    <span class="badge badge-danger">Ditolak</span>
                                @else
                                    <span class="badge badge-secondary">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'Menunggu')
                                    <a href="{{ route('simpanan.edit', $item) }}"
                                        class="btn btn-warning btn-xs mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('simpanan.verify', $item) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-xs mb-1"
                                            onclick="return confirm('Setujui transaksi ini?')">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('simpanan.reject', $item) }}"
                                        method="POST" class="mt-2">
                                        @csrf
                                        <input type="text" name="catatan_verifikasi"
                                            class="form-control form-control-sm mb-1"
                                            placeholder="Alasan penolakan..." required>
                                        <button type="submit" class="btn btn-danger btn-xs"
                                            onclick="return confirm('Tolak transaksi ini?')">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </form>

                                    <form action="{{ route('simpanan.cancel', $item) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-xs mt-1"
                                            onclick="return confirm('Batalkan transaksi ini?')">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Tidak ada aksi</span>
                                    @if($item->catatan_verifikasi)
                                        <div class="small text-muted mt-1">
                                            Catatan: {{ $item->catatan_verifikasi }}
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada transaksi simpanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $simpanan->links() }}
        </div>
    </div>
</div>
@endsection