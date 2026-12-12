<?php

namespace Database\Seeders;

use App\Models\KategoriRuangan;
use App\Models\Peminjaman;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun
        $admin = User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin@kampus.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $mhs = User::create([
            'name' => 'Mahasiswa Contoh',
            'email' => 'mahasiswa@kampus.test',
            'password' => 'password',
            'role' => 'mahasiswa',
            'nim_nip' => '240705111',
        ]);

        $dosen = User::create([
            'name' => 'Dosen Contoh',
            'email' => 'dosen@kampus.test',
            'password' => 'password',
            'role' => 'dosen',
            'nim_nip' => '198001012005011001',
        ]);

        // Kategori
        $lab = KategoriRuangan::create(['nama' => 'Laboratorium']);
        $kelas = KategoriRuangan::create(['nama' => 'Ruang Kelas']);
        $aula = KategoriRuangan::create(['nama' => 'Aula']);

        // Ruangan
        $r1 = Ruangan::create(['kategori_id' => $lab->id, 'nama' => 'Lab Komputer 1', 'lokasi' => 'Gedung FST Lt. 2', 'kapasitas' => 40, 'fasilitas' => 'PC, Proyektor, AC, WiFi']);
        $r2 = Ruangan::create(['kategori_id' => $lab->id, 'nama' => 'Lab Jaringan', 'lokasi' => 'Gedung FST Lt. 3', 'kapasitas' => 30, 'fasilitas' => 'Router, Switch, AC, WiFi']);
        $r3 = Ruangan::create(['kategori_id' => $kelas->id, 'nama' => 'Ruang A101', 'lokasi' => 'Gedung FST Lt. 1', 'kapasitas' => 50, 'fasilitas' => 'Proyektor, AC']);
        $r4 = Ruangan::create(['kategori_id' => $kelas->id, 'nama' => 'Ruang A102', 'lokasi' => 'Gedung FST Lt. 1', 'kapasitas' => 45, 'fasilitas' => 'Proyektor, AC']);
        $r5 = Ruangan::create(['kategori_id' => $aula->id, 'nama' => 'Aula Utama', 'lokasi' => 'Gedung Rektorat', 'kapasitas' => 200, 'fasilitas' => 'Sound System, Panggung, AC']);

        // Peminjaman contoh
        Peminjaman::create(['user_id' => $mhs->id, 'ruangan_id' => $r1->id, 'tanggal' => now()->addDays(1)->toDateString(), 'jam_mulai' => '08:00', 'jam_selesai' => '10:00', 'keperluan' => 'Praktikum tambahan', 'status' => 'diajukan']);
        Peminjaman::create(['user_id' => $mhs->id, 'ruangan_id' => $r3->id, 'tanggal' => now()->addDays(2)->toDateString(), 'jam_mulai' => '13:00', 'jam_selesai' => '15:00', 'keperluan' => 'Diskusi kelompok', 'status' => 'disetujui', 'catatan_admin' => 'Silakan digunakan']);
        Peminjaman::create(['user_id' => $dosen->id, 'ruangan_id' => $r5->id, 'tanggal' => now()->addDays(5)->toDateString(), 'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'keperluan' => 'Seminar jurusan', 'status' => 'diajukan']);
        Peminjaman::create(['user_id' => $mhs->id, 'ruangan_id' => $r2->id, 'tanggal' => now()->addDays(3)->toDateString(), 'jam_mulai' => '10:00', 'jam_selesai' => '12:00', 'keperluan' => 'Latihan jaringan', 'status' => 'ditolak', 'catatan_admin' => 'Ruangan sedang perawatan']);
    }
}