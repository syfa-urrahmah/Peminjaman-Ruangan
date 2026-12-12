<?php

namespace App\Http\Controllers;

use App\Models\KategoriRuangan;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $ruangan = Ruangan::with('kategori')
            ->when($request->q, fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('ruangan.index', compact('ruangan'));
    }

    public function create()
    {
        $kategori = KategoriRuangan::orderBy('nama')->get();
        return view('ruangan.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ruangan', 'public');
        }

        Ruangan::create($data);

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan)
    {
        $kategori = KategoriRuangan::orderBy('nama')->get();
        return view('ruangan.edit', compact('ruangan', 'kategori'));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $data = $this->validasi($request);
        $data['aktif'] = $request->has('aktif');

        if ($request->hasFile('foto')) {
            if ($ruangan->foto) {
                Storage::disk('public')->delete($ruangan->foto);
            }
            $data['foto'] = $request->file('foto')->store('ruangan', 'public');
        }

        $ruangan->update($data);

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan)
    {
        if ($ruangan->foto) {
            Storage::disk('public')->delete($ruangan->foto);
        }
        $ruangan->delete();

        return redirect()->route('ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    public function katalog()
    {
        $ruangan = Ruangan::with('kategori')->where('aktif', true)->orderBy('nama')->get();
        return view('ruangan.katalog', compact('ruangan'));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategori_ruangan,id',
            'nama'        => 'required|string|max:255',
            'lokasi'      => 'required|string|max:255',
            'kapasitas'   => 'required|integer|min:1',
            'fasilitas'   => 'nullable|string',
            'foto'        => 'nullable|image|max:2048',
        ]);
    }
}