@extends('layouts.koperasi')

@section('title', 'Catat Angsuran - KoperasiKu')

@section('content')
<div class="container py-4">
    <h3 class="mb-1">Form Pembayaran Angsuran</h3>
    <p class="text-muted">Pilih jadwal angsuran yang akan dibayar.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('angsuran.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Pinjaman *</label>
                    <select name="pinjaman_id" id="pinjaman_id" class="form-select" required>
                        <option value="">-- Pilih Pinjaman --</option>
                        @foreach($pinjamans as $pinjaman)
                            <option value="{{ $pinjaman->id }}" @selected(old('pinjaman_id') == $pinjaman->id)>
                                {{ $pinjaman->anggota->nama ?? '-' }}
                                - Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jadwal Angsuran *</label>
                    <select name="angsuran_ke" id="angsuran_ke" class="form-select" required>
                        <option value="">-- Pilih jadwal angsuran --</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pembayaran *</label>
                    <input type="date" name="tanggal_bayar" class="form-control"
                        value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pokok Dibayar (Rp) *</label>
                    <input type="number" name="pokok_dibayar" min="0" step="0.01"
                        class="form-control" value="{{ old('pokok_dibayar', 0) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bunga Dibayar (Rp) *</label>
                    <input type="number" name="bunga_dibayar" min="0" step="0.01"
                        class="form-control" value="{{ old('bunga_dibayar', 0) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                <a href="{{ route('angsuran.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const pinjamanSelect = document.getElementById('pinjaman_id');
    const angsuranSelect = document.getElementById('angsuran_ke');
    const jadwal = @json($jadwal);

    function muatJadwal() {
        const pinjamanId = pinjamanSelect.value;
        angsuranSelect.innerHTML = '<option value="">-- Pilih jadwal angsuran --</option>';

        jadwal.filter(a => String(a.pinjaman_id) === String(pinjamanId) && a.status !== 'lunas')
            .forEach(a => {
                const sisa = Math.max(0, a.tagihan - a.dibayar);
                const option = document.createElement('option');
                option.value = a.angsuran_ke;
                option.textContent = 'Angsuran ke-' + a.angsuran_ke +
                    ' | Jatuh tempo: ' + a.jatuh_tempo +
                    ' | Sisa: Rp ' + sisa.toLocaleString('id-ID');
                option.dataset.sisa = sisa;
                option.dataset.tanggal = a.jatuh_tempo;
                angsuranSelect.appendChild(option);
            });
    }

    pinjamanSelect.addEventListener('change', muatJadwal);
    muatJadwal();
});
</script>
@endsection