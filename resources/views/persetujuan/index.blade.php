<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Persetujuan Peminjaman</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 space-y-4">
            @if (session('success'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>
            @endif

            @forelse ($peminjaman as $p)
                <div class="bg-white shadow rounded p-4">
                    <p class="font-semibold">{{ $p->ruangan->nama }} - {{ $p->user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $p->tanggal }}, {{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }} | {{ $p->keperluan }}</p>
                    <p class="text-sm">Status: <b>{{ ucfirst($p->status) }}</b> {{ $p->catatan_admin }}</p>

                    @if ($p->status === 'diajukan')
                        <form method="POST" action="{{ route('persetujuan.update', $p) }}" class="flex gap-2 mt-3">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="catatan_admin" placeholder="Catatan (opsional)" class="flex-1 border-gray-300 rounded">
                            <button name="status" value="disetujui" class="px-3 py-2 bg-green-600 text-white rounded">Setujui</button>
                            <button name="status" value="ditolak" class="px-3 py-2 bg-red-600 text-white rounded">Tolak</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-gray-500">Belum ada pengajuan.</p>
            @endforelse

            {{ $peminjaman->links() }}
        </div>
    </div>
</x-app-layout>