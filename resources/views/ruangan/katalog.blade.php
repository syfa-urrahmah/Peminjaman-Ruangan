<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Katalog Ruangan</h2></x-slot>
    <div class="py-8"><div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($ruangan as $r)
                <div class="bg-white shadow rounded overflow-hidden">
                    @if ($r->foto)
                        <img src="{{ asset('storage/' . $r->foto) }}" class="h-40 w-full object-cover">
                    @else
                        <div class="h-40 bg-gray-200 flex items-center justify-center text-gray-500">Tanpa foto</div>
                    @endif
                    <div class="p-4">
                        <span class="text-xs px-2 py-1 bg-indigo-100 text-indigo-800 rounded">{{ $r->kategori->nama }}</span>
                        <h3 class="font-semibold mt-2">{{ $r->nama }}</h3>
                        <p class="text-sm text-gray-600">{{ $r->lokasi }} &middot; {{ $r->kapasitas }} orang</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $r->fasilitas }}</p>
                        <a href="{{ url('/peminjaman/create/' . $r->id) }}" class="inline-block mt-3 px-4 py-2 bg-indigo-600 text-white rounded">Pinjam</a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">Belum ada ruangan.</p>
            @endforelse
        </div>
    </div></div>
</x-app-layout>