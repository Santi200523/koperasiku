<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Http\Request;
<<<<<<< HEAD
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
=======
>>>>>>> origin/main

class SimpananController extends Controller
{
    public function index(Request $request)
    {
<<<<<<< HEAD
        $query = Simpanan::with(['anggota', 'diverifikator']);

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($builder) use ($q) {
                $builder->where('kode_transaksi', 'like', "%{$q}%")
                    ->orWhereHas('anggota', function ($anggota) use ($q) {
                        $anggota->where('nama', 'like', "%{$q}%")
                            ->orWhere('nomor_anggota', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('jenis_simpanan')) {
            $query->where('jenis_simpanan', $request->jenis_simpanan);
=======
        $query = Simpanan::with('anggota');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('anggota', function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('no_anggota', 'like', "%{$q}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
>>>>>>> origin/main
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $simpanan = $query->latest()->paginate(10)->withQueryString();

<<<<<<< HEAD
        $totalPokok = Simpanan::where('jenis_simpanan', 'Pokok')
            ->where('status', 'Disetujui')->sum('nominal');

        $totalWajib = Simpanan::where('jenis_simpanan', 'Wajib')
            ->where('status', 'Disetujui')->sum('nominal');

        $totalSukarela = Simpanan::where('jenis_simpanan', 'Sukarela')
            ->where('status', 'Disetujui')->sum('nominal');

        $totalSemua = $totalPokok + $totalWajib + $totalSukarela;

        return view('simpanan.index', compact(
            'simpanan',
            'totalPokok',
            'totalWajib',
            'totalSukarela',
            'totalSemua'
=======
        $totalPokok = Simpanan::where('jenis', 'Pokok')->where('status', 'Disetujui')->sum('nominal');
        $totalWajib = Simpanan::where('jenis', 'Wajib')->where('status', 'Disetujui')->sum('nominal');
        $totalSukarela = Simpanan::where('jenis', 'Sukarela')->where('status', 'Disetujui')->sum('nominal');
        $totalSemua = $totalPokok + $totalWajib + $totalSukarela;

        return view('simpanan.index', compact(
            'simpanan', 'totalPokok', 'totalWajib', 'totalSukarela', 'totalSemua'
>>>>>>> origin/main
        ));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();
<<<<<<< HEAD

=======
>>>>>>> origin/main
        return view('simpanan.form', compact('anggota'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
<<<<<<< HEAD
            'jenis_simpanan' => 'required|in:Pokok,Wajib,Sukarela',
            'nominal' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $data['status'] = 'Menunggu';
        $data['kode_transaksi'] = 'SIM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        Simpanan::create($data);

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil ditambahkan.');
=======
            'jenis' => 'required|in:Pokok,Wajib,Sukarela',
            'nominal' => 'required|integer|min:1',
            'tanggal' => 'required|date',
        ]);

        $data['status'] = 'Menunggu';
        Simpanan::create($data);

        return redirect()->route('simpanan.index')->with('success', 'Transaksi simpanan berhasil ditambahkan.');
>>>>>>> origin/main
    }

    public function edit(Simpanan $simpanan)
    {
<<<<<<< HEAD
        if ($simpanan->status !== 'Menunggu') {
            return redirect()->route('simpanan.index')
                ->with('error', 'Hanya transaksi yang menunggu yang dapat diedit.');
        }

        $anggota = Anggota::orderBy('nama')->get();

=======
        $anggota = Anggota::orderBy('nama')->get();
>>>>>>> origin/main
        return view('simpanan.form', compact('simpanan', 'anggota'));
    }

    public function update(Request $request, Simpanan $simpanan)
    {
<<<<<<< HEAD
        if ($simpanan->status !== 'Menunggu') {
            return redirect()->route('simpanan.index')
                ->with('error', 'Transaksi ini tidak dapat diedit.');
        }

        $data = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jenis_simpanan' => 'required|in:Pokok,Wajib,Sukarela',
            'nominal' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:1000',
=======
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jenis' => 'required|in:Pokok,Wajib,Sukarela',
            'nominal' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'status' => 'required|in:Menunggu,Disetujui,Ditolak',
>>>>>>> origin/main
        ]);

        $simpanan->update($data);

<<<<<<< HEAD
        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil diperbarui.');
    }

    public function verify(Simpanan $simpanan)
    {
        if ($simpanan->status !== 'Menunggu') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        $simpanan->update([
            'status' => 'Disetujui',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
            'catatan_verifikasi' => null,
        ]);

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil diverifikasi.');
    }

    public function reject(Request $request, Simpanan $simpanan)
    {
        if ($simpanan->status !== 'Menunggu') {
            return back()->with('error', 'Transaksi ini sudah diproses.');
        }

        $data = $request->validate([
            'catatan_verifikasi' => 'required|string|max:1000',
        ]);

        $simpanan->update([
            'status' => 'Ditolak',
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_pada' => now(),
            'catatan_verifikasi' => $data['catatan_verifikasi'],
        ]);

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi simpanan berhasil ditolak.');
    }

    public function cancel(Simpanan $simpanan)
    {
        if ($simpanan->status !== 'Menunggu') {
            return back()->with('error', 'Hanya transaksi yang menunggu yang dapat dibatalkan.');
        }

        $simpanan->update([
            'status' => 'Dibatalkan',
            'dibatalkan_pada' => now(),
        ]);

        return redirect()->route('simpanan.index')
            ->with('success', 'Transaksi berhasil dibatalkan. Riwayat tetap tersimpan.');
    }
}
=======
        return redirect()->route('simpanan.index')->with('success', 'Transaksi simpanan berhasil diperbarui.');
    }

    public function destroy(Simpanan $simpanan)
    {
        $simpanan->delete();

        return redirect()->route('simpanan.index')->with('success', 'Transaksi simpanan berhasil dihapus.');
    }
}
>>>>>>> origin/main
