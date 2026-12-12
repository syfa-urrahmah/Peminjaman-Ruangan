<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Kelola Ruangan</h2></x-slot>
    <div class="py-8"><div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between mb-4">
            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari ruangan..." class="border-gray-300 rounded">
                <button class="px-3 py-2 bg-gray-700 text-white rounded">Cari</button>
            </form>
            <a href="{{ route('ruangan.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">+ Tambah</a>
        </div>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr><th class="p-3">Foto</th><th class="p-3">Nama</th><th class="p-3">Kategori</th><th class="p-3">Lokasi</th><th class="p-3">Kapasitas</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($ruangan as $r)
                    <tr class="border-t">
                        <td class="p-3">@if ($r->foto)<img src="{{ asset('storage/' . $r->foto) }}" class="h-12 rounded">@endif</td>
                        <td class="p-3">{{ $r->nama }}</td>
                        <td class="p-3">{{ $r->kategori->nama }}</td>
                        <td class="p-3">{{ $r->lokasi }}</td>
                        <td class="p-3">{{ $r->kapasitas }}</td>
                        <td class="p-3">{{ $r->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="p-3 flex gap-3">
                            <a href="{{ route('ruangan.edit', $r) }}" class="text-indigo-600">Edit</a>
                            <form method="POST" action="{{ route('ruangan.destroy', $r) }}" onsubmit="return confirm('Hapus ruangan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada ruangan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $ruangan->links() }}</div>
    </div></div>
</x-app-layout>
