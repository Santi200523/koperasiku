<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
<<<<<<< HEAD
use App\Models\Angsuran;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
=======
use App\Models\Anggota;
use Illuminate\Http\Request;
>>>>>>> origin/main

class PinjamanController extends Controller
{
    public function index()
    {
        $pinjamans = Pinjaman::with('anggota')->latest()->get();
        return view('pinjaman.index', compact('pinjamans'));
    }

    public function create()
    {
        $anggotas = Anggota::where('status', 'aktif')->get();
        return view('pinjaman.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
<<<<<<< HEAD
            'jumlah' => 'required|numeric|min:100000',
            'bunga' => 'required|numeric|min:0',
            'tenor' => 'required|integer|min:1',
=======
            'jumlah'     => 'required|numeric|min:100000',
            'bunga'      => 'required|numeric|min:0',
            'tenor'      => 'required|integer|min:1',
>>>>>>> origin/main
        ]);

        $validated['status'] = 'pengajuan';
        Pinjaman::create($validated);

<<<<<<< HEAD
        return redirect()->route('pinjaman.index')
            ->with('success', 'Pengajuan pinjaman berhasil dibuat!');
    }

    public function setujui(Pinjaman $pinjaman)
    {
        if ($pinjaman->status === 'pengajuan') {
            $pinjaman->update(['status' => 'disetujui']);
        } elseif ($pinjaman->status !== 'disetujui') {
            return redirect()->route('pinjaman.index')
                ->with('success', 'Pinjaman ini sudah ditolak.');
        }

        if ($pinjaman->angsurans()->exists()) {
            return redirect()->route('pinjaman.index')
                ->with('success', 'Pinjaman sudah memiliki jadwal angsuran.');
        }

        DB::transaction(function () use ($pinjaman) {
            $jumlah = (float) $pinjaman->jumlah;
            $tenor = (int) $pinjaman->tenor;
            $bungaBulanan = $jumlah * ((float) $pinjaman->bunga / 100);
            $totalTagihan = $jumlah + ($bungaBulanan * $tenor);
            $totalTerjadwal = 0;

            for ($i = 1; $i <= $tenor; $i++) {
                $tagihan = $i === $tenor
                    ? round($totalTagihan - $totalTerjadwal, 2)
                    : round($totalTagihan / $tenor, 2);

                $totalTerjadwal += $tagihan;

                Angsuran::create([
                    'pinjaman_id' => $pinjaman->id,
                    'angsuran_ke' => $i,
                    'jatuh_tempo' => now()->addMonthsNoOverflow($i)->toDateString(),
                    'jumlah_tagihan' => $tagihan,
                    'jumlah_bayar' => 0,
                    'status' => 'belum_bayar',
                ]);
            }
        });

        return redirect()->route('pinjaman.index')
            ->with('success', 'Pinjaman disetujui dan jadwal angsuran berhasil dibuat!');
    }
    public function tolak(Pinjaman $pinjaman)
    {
        if ($pinjaman->status !== 'pengajuan') {
            return redirect()->route('pinjaman.index')
                ->with('success', 'Pinjaman ini sudah diproses sebelumnya.');
        }

        $pinjaman->update(['status' => 'ditolak']);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Pengajuan pinjaman berhasil ditolak.');
    }
    public function edit(Pinjaman $pinjaman)
    {
        $anggotas = Anggota::all();
        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    public function update(Request $request, Pinjaman $pinjaman)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jumlah' => 'required|numeric|min:100000',
            'bunga' => 'required|numeric|min:0',
            'tenor' => 'required|integer|min:1',
            'status' => 'required|in:pengajuan,disetujui,ditolak,lunas',
        ]);

        $pinjaman->update($validated);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil diperbarui!');
    }

    public function destroy(Pinjaman $pinjaman)
    {
        $pinjaman->delete();

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil dihapus!');
=======
        return redirect()->route('pinjaman.index')->with('success', 'Pengajuan pinjaman berhasil dibuat!');
>>>>>>> origin/main
    }
}
