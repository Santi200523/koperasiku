@extends('layouts.app')

@section('title', 'Form Simpanan')
@section('page-title', isset($simpanan) ? 'Edit Simpanan' : 'Setor Simpanan')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">
            {{ isset($simpanan) ? 'Ubah Data Transaksi' : 'Form Setor Simpanan' }}
        </h3>
    </div>

    <form method="POST"
        action="{{ isset($simpanan) ? route('simpanan.update', $simpanan) : route('simpanan.store') }}">
        @csrf
        @if(isset($simpanan))
            @method('PUT')
        @endif

        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label>Anggota *</label>
                <select name="anggota_id" class="form-control" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($anggota as $a)
                        <option value="{{ $a->id }}"
                            @selected(old('anggota_id', $simpanan->anggota_id ?? '') == $a->id)>
                            {{ $a->nomor_anggota }} - {{ $a->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Simpanan *</label>
                <select name="jenis_simpanan" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    @foreach(['Pokok', 'Wajib', 'Sukarela'] as $jenis)
                        <option value="{{ $jenis }}"
                            @selected(old('jenis_simpanan', $simpanan->jenis_simpanan ?? '') == $jenis)>
                            Simpanan {{ $jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nominal (Rp) *</label>
                <input type="number" min="1" name="nominal"
                    class="form-control"
                    value="{{ old('nominal', $simpanan->nominal ?? '') }}"
                    placeholder="Masukkan nominal simpanan" required>
            </div>

            <div class="form-group">
                <label>Tanggal *</label>
                <input type="date" name="tanggal" class="form-control"
                    value="{{ old('tanggal', isset($simpanan) ? $simpanan->tanggal->format('Y-m-d') : date('Y-m-d')) }}"
                    required>
            </div>

            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"
                    placeholder="Keterangan transaksi (opsional)">{{ old('keterangan', $simpanan->keterangan ?? '') }}</textarea>
            </div>

            @if(isset($simpanan))
                <div class="alert alert-info">
                    Status transaksi saat ini: <strong>{{ $simpanan->status }}</strong>.
                    Perubahan status dilakukan melalui tombol verifikasi pada halaman daftar.
                </div>
            @endif
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('simpanan.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection