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
                'Total Ruangan' => Ruangan::count(),
                'Menunggu Persetujuan' => Peminjaman::where('status', 'diajukan')->count(),
                'Peminjaman Disetujui' => Peminjaman::where('status', 'disetujui')->count(),
            ];
        } else {
            $milik = Peminjaman::where('user_id', $user->id);
            $kartu = [
                'Pengajuan Saya' => (clone $milik)->count(),
                'Menunggu' => (clone $milik)->where('status', 'diajukan')->count(),
                'Disetujui' => (clone $milik)->where('status', 'disetujui')->count(),
            ];
        }

        return view('dashboard', compact('kartu'));
    }
}