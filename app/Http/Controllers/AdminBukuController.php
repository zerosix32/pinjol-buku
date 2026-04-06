<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class AdminBukuController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        $bukus = Buku::all();
        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        $user = auth()->user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'kategori' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        Buku::create($request->all());

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        $user = auth()->user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $user = auth()->user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'kategori' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $buku->update($request->all());

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $user = auth()->user();
        if (!$user || !$user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}