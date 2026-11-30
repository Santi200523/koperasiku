<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanSimpananController extends Controller
{
    private function dataLaporan(Request $request): array
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $mulai = $request->tanggal_mulai;
        $akhir = $request->tanggal_akhir;

        $simpanans = Simpanan::with('anggota')
            ->when($mulai, fn ($q) => $q->whereDate('tanggal', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('tanggal', '<=', $akhir))
            ->latest('tanggal')
            ->get();

        $totalSimpanan = $simpanans->where('status', 'Disetujui')->sum('nominal');
        $totalMenunggu = $simpanans->where('status', 'Menunggu')->sum('nominal');
        $totalDitolak = $simpanans->where('status', 'Ditolak')->sum('nominal');

        return compact(
            'simpanans',
            'totalSimpanan',
            'totalMenunggu',
            'totalDitolak',
            'mulai',
            'akhir'
        );
    }

    public function index(Request $request)
    {
        return view('laporan.simpanan', $this->dataLaporan($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->dataLaporan($request);

        return Pdf::loadView('laporan.pdf-simpanan', $data)
            ->setPaper('a4', 'landscape')
            ->download('laporan-simpanan-' . now()->format('Ymd') . '.pdf');
    }
}