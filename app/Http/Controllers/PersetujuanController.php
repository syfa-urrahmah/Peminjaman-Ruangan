<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PersetujuanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'ruangan'])->latest()->paginate(10);

        return view('persetujuan.index', compact('peminjaman'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $data = $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:255',
        ]);

        abort_if($peminjaman->status !== 'diajukan', 403);

        $bentrok = $data['status'] === 'disetujui' && Peminjaman::where('ruangan_id', $peminjaman->ruangan_id)
            ->where('tanggal', $peminjaman->tanggal)
            ->where('status', 'disetujui')
            ->where('jam_mulai', '<', $peminjaman->jam_selesai)
            ->where('jam_selesai', '>', $peminjaman->jam_mulai)
            ->exists();

        if ($bentrok) {
            return back()->withErrors(['status' => 'Jadwal bentrok dengan peminjaman yang sudah disetujui.']);
        }

        $peminjaman->update($data);

        return back()->with('success', 'Status peminjaman diperbarui.');
    }
}