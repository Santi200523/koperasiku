<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Models\PembayaranAngsuran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPinjamanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $mulai = $request->tanggal_mulai;
        $akhir = $request->tanggal_akhir;

        $pinjamans = Pinjaman::with(['anggota', 'angsurans'])
            ->where('status', 'disetujui')
            ->when($mulai, fn ($q) => $q->whereDate('created_at', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('created_at', '<=', $akhir))
            ->latest()
            ->get();

        $angsuranQuery = Angsuran::with(['pinjaman.anggota', 'pembayarans'])
            ->whereHas('pinjaman', function ($q) use ($mulai, $akhir) {
                $q->where('status', 'disetujui')
                  ->when($mulai, fn ($sub) => $sub->whereDate('created_at', '>=', $mulai))
                  ->when($akhir, fn ($sub) => $sub->whereDate('created_at', '<=', $akhir));
            });

        $angsurans = $angsuranQuery->get();

        $tunggakan = $angsurans->filter(function ($item) {
            return $item->status !== 'lunas'
                && $item->jatuh_tempo
                && $item->jatuh_tempo->format('Y-m-d') < now()->format('Y-m-d')
                && (float) $item->jumlah_tagihan > (float) $item->jumlah_bayar;
        })->values();

        $belumLunas = $angsurans->filter(function ($item) {
            return $item->status !== 'lunas'
                && max(0, (float) $item->jumlah_tagihan - (float) $item->jumlah_bayar) > 0;
        })->values();
        $totalPinjaman = $pinjamans->sum('jumlah');
        $totalTagihan = $angsurans->sum('jumlah_tagihan');
        $totalDibayar = PembayaranAngsuran::whereHas('angsuran.pinjaman', function ($q) use ($mulai, $akhir) {
            $q->where('status', 'disetujui')
              ->when($mulai, fn ($sub) => $sub->whereDate('created_at', '>=', $mulai))
              ->when($akhir, fn ($sub) => $sub->whereDate('created_at', '<=', $akhir));
        })->when($mulai, fn ($q) => $q->whereDate('tanggal_bayar', '>=', $mulai))
          ->when($akhir, fn ($q) => $q->whereDate('tanggal_bayar', '<=', $akhir))
          ->sum('total_bayar');

        $sisaTagihan = $angsurans->sum(function ($item) {
            return max(0, (float) $item->jumlah_tagihan - (float) $item->jumlah_bayar);
        });

        return view('laporan.pinjaman', compact(
            'pinjamans',
            'angsurans',
            'tunggakan',
            'belumLunas',
            'totalPinjaman',
            'totalTagihan',
            'totalDibayar',
            'sisaTagihan',
            'mulai',
            'akhir'
        ));
    }

    public function pdf(Request $request)
    {
        $data = $this->indexData($request);

        return Pdf::loadView('laporan.pdf-pinjaman', $data)
            ->setPaper('a4', 'landscape')
            ->download('laporan-pinjaman-' . now()->format('Ymd') . '.pdf');
    }

    private function indexData(Request $request): array
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $mulai = $request->tanggal_mulai;
        $akhir = $request->tanggal_akhir;

        $pinjamans = Pinjaman::with(['anggota', 'angsurans'])
            ->where('status', 'disetujui')
            ->when($mulai, fn ($q) => $q->whereDate('created_at', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('created_at', '<=', $akhir))
            ->latest()->get();

        $angsurans = Angsuran::with(['pinjaman.anggota', 'pembayarans'])
            ->whereHas('pinjaman', function ($q) use ($mulai, $akhir) {
                $q->where('status', 'disetujui')
                  ->when($mulai, fn ($sub) => $sub->whereDate('created_at', '>=', $mulai))
                  ->when($akhir, fn ($sub) => $sub->whereDate('created_at', '<=', $akhir));
            })->get();

        $tunggakan = $angsurans->filter(fn ($item) =>
            $item->status !== 'lunas'
            && $item->jatuh_tempo
            && $item->jatuh_tempo->format('Y-m-d') < now()->format('Y-m-d')
            && (float) $item->jumlah_tagihan > (float) $item->jumlah_bayar
        )->values();

        $belumLunas = $angsurans->filter(function ($item) {
            return $item->status !== 'lunas'
                && max(0, (float) $item->jumlah_tagihan - (float) $item->jumlah_bayar) > 0;
        })->values();
        $totalPinjaman = $pinjamans->sum('jumlah');
        $totalTagihan = $angsurans->sum('jumlah_tagihan');
        $totalDibayar = PembayaranAngsuran::whereHas('angsuran.pinjaman', function ($q) use ($mulai, $akhir) {
            $q->where('status', 'disetujui')
              ->when($mulai, fn ($sub) => $sub->whereDate('created_at', '>=', $mulai))
              ->when($akhir, fn ($sub) => $sub->whereDate('created_at', '<=', $akhir));
        })->when($mulai, fn ($q) => $q->whereDate('tanggal_bayar', '>=', $mulai))
          ->when($akhir, fn ($q) => $q->whereDate('tanggal_bayar', '<=', $akhir))
          ->sum('total_bayar');

        $sisaTagihan = $angsurans->sum(fn ($item) =>
            max(0, (float) $item->jumlah_tagihan - (float) $item->jumlah_bayar)
        );

        return compact(
            'pinjamans', 'angsurans', 'tunggakan', 'belumLunas',
            'totalPinjaman', 'totalTagihan', 'totalDibayar',
            'sisaTagihan', 'mulai', 'akhir'
        );
    }
}
