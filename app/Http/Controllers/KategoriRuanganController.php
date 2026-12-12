<?php

namespace App\Http\Controllers;

use App\Models\KategoriRuangan;
use Illuminate\Http\Request;

class KategoriRuanganController extends Controller
{
    public function index()
    {
        $kategori = KategoriRuangan::withCount('ruangan')->orderBy('nama')->get();
        return view('kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:100']);
        KategoriRuangan::create(['nama' => $request->nama]);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroy(KategoriRuangan $kategori)
    {
        if ($kategori->ruangan()->exists()) {
            return back()->withErrors(['nama' => 'Kategori masih dipakai ruangan, tidak bisa dihapus.']);
        }
        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}