<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Kategori Ruangan</h2></x-slot>
    <div class="py-8"><div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('kategori.store') }}" class="flex gap-2 mb-4">
            @csrf
            <input type="text" name="nama" placeholder="Nama kategori baru" class="flex-1 border-gray-300 rounded">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah</button>
        </form>

        <div class="bg-white shadow rounded">
            @foreach ($kategori as $k)
                <div class="flex justify-between items-center p-3 border-b">
                    <span>{{ $k->nama }} <span class="text-xs text-gray-500">({{ $k->ruangan_count }} ruangan)</span></span>
                    <form method="POST" action="{{ route('kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 text-sm">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div></div>
</x-app-layout>