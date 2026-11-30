@extends('layouts.koperasi')

@section('title', 'Edit Pinjaman')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4>Edit Data Pinjaman</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('pinjaman.update', $pinjaman->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Anggota</label>
                    <select name="anggota_id" class="form-control" required>
                        @foreach($anggotas as $anggota)
                            <option value="{{ $anggota->id }}"
                                {{ $pinjaman->anggota_id == $anggota->id ? 'selected' : '' }}>
                                {{ $anggota->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Jumlah Pinjaman</label>
                    <input type="number" name="jumlah" class="form-control"
                        value="{{ $pinjaman->jumlah }}" min="100000" required>
                </div>

                <div class="mb-3">
                    <label>Bunga (%)</label>
                    <input type="number" name="bunga" class="form-control"
                        value="{{ $pinjaman->bunga }}" min="0" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label>Tenor (Bulan)</label>
                    <input type="number" name="tenor" class="form-control"
                        value="{{ $pinjaman->tenor }}" min="1" required>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        @foreach(['pengajuan', 'disetujui', 'ditolak', 'lunas'] as $status)
                            <option value="{{ $status }}"
                                {{ $pinjaman->status == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection