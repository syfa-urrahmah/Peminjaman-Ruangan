<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $kartu = [
                'Total ruangan' => Ruangan::count(),
                'Menunggu persetujuan' => Peminjaman::where('status', 'diajukan')->count(),
                'Peminjaman disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            ];
            $query = Peminjaman::with(['ruangan', 'user'])->latest();
        } else {
            $milik = Peminjaman::where('user_id', $user->id);
            $kartu = [
                'Pengajuan saya' => (clone $milik)->count(),
                'Menunggu' => (clone $milik)->where('status', 'diajukan')->count(),
                'Disetujui' => (clone $milik)->where('status', 'disetujui')->count(),
            ];
            $query = Peminjaman::with(['ruangan', 'user'])->where('user_id', $user->id)->latest();
        }

        $terbaru = $query->limit(5)->get();

        return view('dashboard', compact('kartu', 'terbaru'));
    }
}