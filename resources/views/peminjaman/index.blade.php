<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Riwayat Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow rounded overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Ruangan</th>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Jam</th>
                            <th class="p-3">Keperluan</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Catatan</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $p)
                            @php
                                $warna = match ($p->status) {
                                    'diajukan' => 'bg-yellow-100 text-yellow-800',
                                    'disetujui' => 'bg-green-100 text-green-800',
                                    'ditolak' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <tr class="border-t">
                                <td class="p-3">{{ $p->ruangan->nama }}</td>
                                <td class="p-3">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                                <td class="p-3">{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</td>
                                <td class="p-3">{{ $p->keperluan }}</td>
                                <td class="p-3"><span class="px-2 py-1 rounded text-xs {{ $warna }}">{{ ucfirst($p->status) }}</span></td>
                                <td class="p-3">{{ $p->catatan_admin ?? '-' }}</td>
                                <td class="p-3">
                                    @if ($p->status === 'diajukan')
                                        <form method="POST" action="{{ route('peminjaman.batal', $p) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button class="text-red-600 hover:underline">Batalkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-4 text-center text-gray-500">Belum ada peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $peminjaman->links() }}</div>
        </div>
    </div>
</x-app-layout>