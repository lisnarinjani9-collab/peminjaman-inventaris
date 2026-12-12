<?php

namespace App\Http\Controllers\petugas_gudang;

use Illuminate\Support\Facades\Auth;
use App\Models\ReturnLog;
use App\Models\Borrowing;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // daftar yang lagi dipinjam dan yang sudah dikembalikan
    public function index()
    {
        $pengembalian = Borrowing::with('karyawan', 'details.asset', 'returnLog')
            ->whereIn('status', ['dipinjam', 'dikembalikan'])
            ->latest()
            ->get();

        return view('petugas_gudang.pages.pengembalian.pengembalian', compact('pengembalian'));
    }

    // form verifikasi pengembalian
    public function edit($id)
    {
        $peminjaman = Borrowing::with('karyawan', 'details.asset')->findOrFail($id);
        return view('petugas_gudang.pages.pengembalian.verifikasi', compact('peminjaman'));
    }

    // petugas memverifikasi aset yang dikembalikan karyawan
    public function update(Request $request, Borrowing $peminjaman)
    {
        // kondisi aset waktu dikembalikan wajib diisi, catatan boleh kosong
        $request->validate([
            'kondisi_kembali' => 'required|in:baik,rusak_ringan,rusak_berat',
            'denda' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string|max:255',
        ]);

        // cuma yang statusnya 'dipinjam' yang bisa dikembalikan
        if ($peminjaman->status != 'dipinjam') {
            return redirect()->route('petugas.pengembalian')->with('error', 'Aset ini tidak sedang dipinjam');
        }

        $peminjaman->load('details.asset');

        // catat pengembaliannya: siapa petugasnya, kondisi asetnya, dan catatan
        ReturnLog::create([
            'peminjaman_id' => $peminjaman->id,
            'diverifikasi_oleh' => Auth::id(),
            'kondisi_kembali' => $request->kondisi_kembali,
            // kalau kondisinya baik denda otomatis 0, selain itu pakai angka yang diisi (kosong = 0)
            'denda' => $request->kondisi_kembali == 'baik' ? 0 : ($request->denda ?? 0),
            'catatan' => $request->catatan,
        ]);

        // stok tiap aset ditambah lagi sesuai jumlah yang dulu dipinjam
        foreach ($peminjaman->details as $detail) {
            $detail->asset->update([
                'stok_tersedia' => $detail->asset->stok_tersedia + $detail->jumlah,
            ]);
        }

        // terakhir, ubah status pengajuan jadi 'dikembalikan'
        $peminjaman->update([
            'status' => 'dikembalikan',
        ]);

        return redirect()->route('petugas.pengembalian')->with('success', 'Pengembalian berhasil diverifikasi');
    }

    // halaman detail pengembalian (lengkap sama catatan petugas)
    public function show($id)
    {
        $peminjaman = Borrowing::with('karyawan', 'details.asset', 'returnLog.petugas')->findOrFail($id);
        return view('petugas_gudang.pages.pengembalian.show', compact('peminjaman'));
    }
}
