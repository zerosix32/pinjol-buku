<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function buku()
    {
        $bukus = Buku::orderBy('judul')->get();

        return view('library.buku', compact('bukus'));
    }

    public function peminjaman()
    {
        $history = Peminjaman::with('buku', 'user')
            ->where('user_id', auth()->id())
            ->orderBy('tanggal_pinjam', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'nama' => $p->user->name,
                    'buku' => $p->buku->judul,
                    'tanggal_pinjam' => $p->tanggal_pinjam->format('d M Y'),
                    'status' => $p->status === 'dipinjam' ? 'Dipinjam' : 'Kembali',
                    'status_raw' => $p->status,
                ];
            });

        $bukus = Buku::where('stok', '>', 0)->orderBy('judul')->get();

        return view('library.peminjaman', compact('history', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
        ]);

        $buku = Buku::find($request->buku_id);

        if (!$buku->isAvailable()) {
            return back()->with('error', 'Buku tidak tersedia.');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
        ]);

        return back()->with('success', 'Buku berhasil dipinjam.');
    }

    public function kembali(Peminjaman $peminjaman)
    {
        if ($peminjaman->user_id !== auth()->id()) {
            abort(403);
        }

        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan.');
    }

    public function pengembalian()
    {
        $returns = Peminjaman::with('buku', 'user')
            ->where('user_id', auth()->id())
            ->where('status', 'dikembalikan')
            ->orderBy('tanggal_kembali', 'desc')
            ->get()
            ->map(function ($p) {
                return [
                    'nama' => $p->user->name,
                    'buku' => $p->buku->judul,
                    'tanggal_kembali' => $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '-',
                    'kondisi' => 'Baik',
                ];
            });

        return view('library.pengembalian', compact('returns'));
    }

    public function laporan()
    {
        $summary = [
            'total_buku' => Buku::count(),
            'dipinjam' => 7,
            'kembali' => 18,
            'anggota_aktif' => 32,
        ];

        $reports = [
            ['judul' => 'Buku Paling Sering Dipinjam', 'nilai' => 'Laravel Dasar'],
            ['judul' => 'Kategori Teraktif', 'nilai' => 'Pemrograman'],
            ['judul' => 'Jumlah Pengembalian Hari Ini', 'nilai' => 2],
        ];

        return view('library.laporan', compact('summary', 'reports'));
    }
}
