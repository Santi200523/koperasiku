@extends('layouts.koperasi')

@section('title', 'Data Pinjaman - KoperasiKu')
@section('page-title', 'Data Pinjaman')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Data Pinjaman</h3>
            <p class="text-muted">Kelola pengajuan dan persetujuan pinjaman anggota.</p>
        </div>
        <a href="{{ route('pinjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajukan Pinjaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Jumlah Pinjaman</th>
                        <th>Bunga (%)</th>
                        <th>Tenor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjamans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->anggota->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->bunga }}%</td>
                        <td>{{ $item->tenor }} bulan</td>
                        <td>
                            @if($item->status == 'pengajuan')
                                <span class="badge badge-warning">Pengajuan</span>
                            @elseif($item->status == 'disetujui')
                                <span class="badge badge-success">Disetujui</span>
                            @elseif($item->status == 'lunas')
                                <span class="badge badge-primary">Lunas</span>
                            @else
                                <span class="badge badge-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'pengajuan')
                                <form action="{{ route('pinjaman.setujui', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui pengajuan pinjaman ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                                <form action="{{ route('pinjaman.tolak', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tolak pengajuan pinjaman ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('pinjaman.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('pinjaman.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pinjaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-secondary btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data pinjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection