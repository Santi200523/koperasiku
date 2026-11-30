<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Angsuran;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanAngsuranController extends Controller
{
    public function index(Request $request)
    {
        $mulai = $request->input('mulai');
        $akhir = $request->input('akhir');

        $angsurans = Angsuran::with(['pinjaman.anggota'])
            ->when($mulai, fn ($q) => $q->whereDate('jatuh_tempo', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('jatuh_tempo', '<=', $akhir))
            ->orderBy('jatuh_tempo')
            ->get();

        $totalTagihan = $angsurans->sum('jumlah_tagihan');
        $totalBayar = $angsurans->sum('jumlah_bayar');

        return view('laporan.angsuran', compact(
            'angsurans',
            'mulai',
            'akhir',
            'totalTagihan',
            'totalBayar'
        ));
    }

    public function pdf(Request $request)
    {
        $mulai = $request->input('mulai');
        $akhir = $request->input('akhir');

        $angsurans = Angsuran::with(['pinjaman.anggota'])
            ->when($mulai, fn ($q) => $q->whereDate('jatuh_tempo', '>=', $mulai))
            ->when($akhir, fn ($q) => $q->whereDate('jatuh_tempo', '<=', $akhir))
            ->orderBy('jatuh_tempo')
            ->get();

        $totalTagihan = $angsurans->sum('jumlah_tagihan');
        $totalBayar = $angsurans->sum('jumlah_bayar');

        $pdf = Pdf::loadView('laporan.angsuran_pdf', compact(
            'angsurans',
            'mulai',
            'akhir',
            'totalTagihan',
            'totalBayar'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-angsuran.pdf');
    }
}