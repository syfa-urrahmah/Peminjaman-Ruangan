<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with('ruangan')->where('user_id', auth()->id())->latest()->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create(Ruangan $ruangan)
    {
        return view('peminjaman.create', compact('ruangan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ruangan_id'  => 'required|exists:ruangan,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'keperluan'   => 'required|string|max:255',
        ]);

        $bentrok = Peminjaman::where('ruangan_id', $data['ruangan_id'])
            ->where('tanggal', $data['tanggal'])
            ->where('status', 'disetujui')
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors(['jam_mulai' => 'Jadwal bentrok dengan peminjaman lain.']);
        }

        Peminjaman::create($data + ['user_id' => auth()->id(), 'status' => 'diajukan']);

        return redirect()->route('peminjaman.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function batal(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== auth()->id() || $peminjaman->status !== 'diajukan', 403);
        $peminjaman->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pengajuan dibatalkan.');
    }
}