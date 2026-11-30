@extends('layouts.koperasi')

@section('title', 'Angsuran dan Laporan - KoperasiKu')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Angsuran dan Pembayaran</h3>
            <p class="text-muted mb-0">Kelola pembayaran dan konfirmasi penerimaan cicilan.</p>
        </div>
        <a href="{{ route('angsuran.create') }}" class="btn btn-primary">+ Catat Pembayaran</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Anggota</th>
                        <th>Angsuran Ke</th>
                        <th>Jatuh Tempo</th>
                        <th>Tagihan</th>
                        <th>Diterima</th>
                        <th>Sisa Tagihan</th>
                        <th>Status Angsuran</th>
                        <th>Riwayat Pembayaran / Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($angsurans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->pinjaman->anggota->nama ?? '-' }}</td>
                        <td>Ke-{{ $item->angsuran_ke }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->jatuh_tempo)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($item->jumlah_tagihan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format(max(0, $item->jumlah_tagihan - $item->jumlah_bayar), 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $item->status === 'lunas' ? 'text-bg-success' : 'text-bg-warning' }}">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('pinjaman.kartu', $item->pinjaman_id) }}"
                               class="btn btn-sm btn-outline-danger mb-2">
                                Cetak Kartu PDF
                            </a>

                            @forelse($item->pembayarans as $bayar)
                                <div class="border rounded p-2 mb-2">
                                    <div>
                                        <strong>{{ $bayar->kode_kwitansi }}</strong>
                                    </div>
                                    <div>
                                        Rp {{ number_format($bayar->total_bayar, 0, ',', '.') }}
                                    </div>
                                    <span class="badge
                                        {{ $bayar->status === 'diterima' ? 'text-bg-success' :
                                           ($bayar->status === 'ditolak' ? 'text-bg-danger' : 'text-bg-warning') }}">
                                        {{ ucfirst(str_replace('_', ' ', $bayar->status)) }}
                                    </span>

                                    @if($bayar->status === 'menunggu_konfirmasi')
                                        <div class="d-flex gap-1 mt-2">
                                            <form method="POST" action="{{ route('angsuran.terima', $bayar->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-success"
                                                        onclick="return confirm('Terima pembayaran ini?')">
                                                    Terima
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('angsuran.tolak', $bayar->id) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Tolak pembayaran ini?')">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @elseif($bayar->status === 'diterima')
                                        <div class="mt-2">
                                            <a href="{{ route('angsuran.kwitansi', $bayar->id) }}"
                                               class="btn btn-sm btn-outline-success">
                                                Cetak Kwitansi
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <span class="text-muted small">Belum ada pembayaran</span>
                            @endforelse
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            Belum ada jadwal angsuran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection