@extends('layouts.koperasi')

@section('title', 'Laporan Pinjaman - KoperasiKu')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Laporan Pinjaman</h3>
            <p class="text-muted mb-0">Rekapitulasi pinjaman, pembayaran, dan tunggakan anggota.</p>
        </div>
        <a href="{{ route('laporan.pinjaman.pdf', request()->query()) }}" class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.pinjaman') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" value="{{ $mulai }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ $akhir }}">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary" type="submit">Tampilkan Laporan</button>
                    <a href="{{ route('laporan.pinjaman') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Pinjaman Disetujui</div>
                    <h4 class="fw-bold text-primary mt-2">Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</h4>
                    <small>{{ $pinjamans->count() }} pinjaman</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Tagihan Angsuran</div>
                    <h4 class="fw-bold text-info mt-2">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h4>
                    <small>Seluruh angsuran dalam periode</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Pembayaran Diterima</div>
                    <h4 class="fw-bold text-success mt-2">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</h4>
                    <small>Total pembayaran tercatat</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Sisa Tagihan</div>
                    <h4 class="fw-bold text-danger mt-2">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</h4>
                    <small>{{ $tunggakan->count() }} angsuran menunggak</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Daftar Pinjaman Disetujui</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Tanggal Pengajuan</th>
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
                        <td><span class="badge bg-success">Disetujui</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada pinjaman pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-danger text-white fw-bold">Daftar Angsuran Menunggak</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Angsuran Ke</th>
                        <th>Jatuh Tempo</th>
                        <th>Tagihan</th>
                        <th>Sudah Dibayar</th>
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
                        <td class="text-danger fw-bold">
                            Rp {{ number_format(max(0, $item->jumlah_tagihan - $item->jumlah_bayar), 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada tunggakan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-warning text-dark fw-bold">
            Daftar Angsuran Belum Lunas
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Angsuran Ke</th>
                        <th>Jatuh Tempo</th>
                        <th>Tagihan</th>
                        <th>Sudah Dibayar</th>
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
                        <td class="fw-bold">
                            Rp {{ number_format(max(0, $item->jumlah_tagihan - $item->jumlah_bayar), 0, ',', '.') }}
                        </td>
                        <td>
                            @if($item->jatuh_tempo && $item->jatuh_tempo->format('Y-m-d') < now()->format('Y-m-d'))
                                <span class="badge bg-danger">Menunggak</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Jatuh Tempo</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted">Semua angsuran sudah lunas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection