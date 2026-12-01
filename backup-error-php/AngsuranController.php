<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
<<<<<<< HEAD
use App\Models\PembayaranAngsuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
=======
use Illuminate\Http\Request;
>>>>>>> origin/main

class AngsuranController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $angsurans = Angsuran::with([
            'pinjaman.anggota',
            'pembayarans'
        ])->latest()->get();

=======
        $angsurans = Angsuran::with('pinjaman.anggota')->latest()->get();
>>>>>>> origin/main
        return view('angsuran.index', compact('angsurans'));
    }

    public function create()
    {
<<<<<<< HEAD
        $pinjamans = Pinjaman::where('status', 'disetujui')
            ->with('anggota')
            ->get();

        $jadwal = Angsuran::whereHas('pinjaman', function ($query) {
                $query->where('status', 'disetujui');
            })
            ->orderBy('pinjaman_id')
            ->orderBy('angsuran_ke')
            ->get()
            ->map(function ($a) {
                return [
                    'id' => $a->id,
                    'pinjaman_id' => $a->pinjaman_id,
                    'angsuran_ke' => $a->angsuran_ke,
                    'jatuh_tempo' => $a->jatuh_tempo->format('Y-m-d'),
                    'tagihan' => (float) $a->jumlah_tagihan,
                    'dibayar' => (float) $a->jumlah_bayar,
                    'status' => $a->status,
                ];
            })->values();

        return view('angsuran.create', compact('pinjamans', 'jadwal'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'pinjaman_id' => 'required|exists:pinjamans,id',
            'angsuran_ke' => 'required|integer|min:1',
            'pokok_dibayar' => 'required|numeric|min:0',
            'bunga_dibayar' => 'required|numeric|min:0',
            'tanggal_bayar' => 'required|date',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $totalBayar = (float) $data['pokok_dibayar'] + (float) $data['bunga_dibayar'];

        if ($totalBayar <= 0) {
            throw ValidationException::withMessages([
                'pokok_dibayar' => 'Pembayaran harus lebih dari nol.',
            ]);
        }

        $pinjaman = Pinjaman::findOrFail($data['pinjaman_id']);

        if ($pinjaman->status !== 'disetujui') {
            return back()->withInput()->withErrors([
                'pinjaman_id' => 'Pinjaman belum disetujui.',
            ]);
        }

        DB::transaction(function () use ($data, $totalBayar) {
            $angsuran = Angsuran::where('pinjaman_id', $data['pinjaman_id'])
                ->where('angsuran_ke', $data['angsuran_ke'])
                ->lockForUpdate()
                ->first();

            if (!$angsuran || $angsuran->status === 'lunas') {
                throw ValidationException::withMessages([
                    'angsuran_ke' => 'Jadwal tidak ditemukan atau sudah lunas.',
                ]);
            }

            $menunggu = PembayaranAngsuran::where('angsuran_id', $angsuran->id)
                ->where('status', 'menunggu_konfirmasi')
                ->sum('total_bayar');

            $sisa = (float) $angsuran->jumlah_tagihan
                - (float) $angsuran->jumlah_bayar
                - (float) $menunggu;

            if ($totalBayar > $sisa) {
                throw ValidationException::withMessages([
                    'pokok_dibayar' => 'Pembayaran melebihi sisa tagihan Rp '
                        . number_format(max(0, $sisa), 0, ',', '.'),
                ]);
            }

            PembayaranAngsuran::create([
                'angsuran_id' => $angsuran->id,
                'kode_kwitansi' => 'KW-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'tanggal_bayar' => $data['tanggal_bayar'],
                'pokok_dibayar' => $data['pokok_dibayar'],
                'bunga_dibayar' => $data['bunga_dibayar'],
                'total_bayar' => $totalBayar,
                'status' => 'menunggu_konfirmasi',
                'user_id' => Auth::id(),
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        return redirect()->route('angsuran.index')
            ->with('success', 'Pembayaran berhasil dicatat dan menunggu konfirmasi.');
    }
    public function terima(PembayaranAngsuran $pembayaran)
    {
        DB::transaction(function () use ($pembayaran) {
            $bayar = PembayaranAngsuran::whereKey($pembayaran->id)
                ->lockForUpdate()->firstOrFail();

            if ($bayar->status !== 'menunggu_konfirmasi') {
                return;
            }

            $angsuran = Angsuran::whereKey($bayar->angsuran_id)
                ->lockForUpdate()->firstOrFail();

            $sisa = (float) $angsuran->jumlah_tagihan
                - (float) $angsuran->jumlah_bayar;

            if ((float) $bayar->total_bayar > $sisa) {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran melebihi sisa tagihan.',
                ]);
            }

            $jumlahBaru = (float) $angsuran->jumlah_bayar
                + (float) $bayar->total_bayar;

            $bayar->update(['status' => 'diterima']);

            $angsuran->update([
                'jumlah_bayar' => $jumlahBaru,
                'status' => $jumlahBaru >= (float) $angsuran->jumlah_tagihan
                    ? 'lunas'
                    : 'belum_bayar',
            ]);
        });

        return redirect()->route('angsuran.index')
            ->with('success', 'Pembayaran berhasil diterima.');
    }

    public function tolak(PembayaranAngsuran $pembayaran)
    {
        if ($pembayaran->status !== 'menunggu_konfirmasi') {
            return redirect()->route('angsuran.index')
                ->with('success', 'Pembayaran ini sudah diproses.');
        }

        $pembayaran->update(['status' => 'ditolak']);

        return redirect()->route('angsuran.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
    public function kwitansi(PembayaranAngsuran $pembayaran)
    {
        if ($pembayaran->status !== 'diterima') {
            return redirect()->route('angsuran.index')
                ->with('success', 'Kwitansi hanya tersedia untuk pembayaran yang diterima.');
        }
        $pembayaran->load([
            'angsuran.pinjaman.anggota',
            'user'
        ]);

        return \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'pdf.kwitansi',
            compact('pembayaran')
        )->setPaper('a5', 'portrait')
         ->download('kwitansi-' . $pembayaran->kode_kwitansi . '.pdf');
    }

    public function kartu(Pinjaman $pinjaman)
    {
        $pinjaman->load([
            'anggota',
            'angsurans.pembayarans'
        ]);

        return \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'pdf.kartu-angsuran',
            compact('pinjaman')
        )->setPaper('a4', 'portrait')
         ->download('kartu-angsuran-' . $pinjaman->id . '.pdf');
    }
}
=======
        $pinjamans = Pinjaman::whereIn('status', ['disetujui'])->with('anggota')->get();
        return view('angsuran.create', compact('pinjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pinjaman_id'    => 'required|exists:pinjamans,id',
            'angsuran_ke'    => 'required|integer|min:1',
            'jatuh_tempo'    => 'required|date',
            'jumlah_tagihan' => 'required|numeric|min:1000',
            'jumlah_bayar'   => 'required|numeric|min:1000',
        ]);

        $validated['status'] = 'lunas';
        Angsuran::create($validated);

        return redirect()->route('angsuran.index')->with('success', 'Pembayaran angsuran berhasil dicatat!');
    }
}
>>>>>>> origin/main
