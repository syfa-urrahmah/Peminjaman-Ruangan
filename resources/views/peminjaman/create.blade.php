<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ajukan Peminjaman: {{ $ruangan->nama }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">
            <p class="text-sm text-gray-600 mb-4">
                Lokasi: {{ $ruangan->lokasi }} &middot; Kapasitas: {{ $ruangan->kapasitas }} orang
            </p>

            <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="ruangan_id" value="{{ $ruangan->id }}">

                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal') }}"
                           min="{{ date('Y-m-d') }}" class="w-full border-gray-300 rounded">
                    @error('tanggal')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}"
                               class="w-full border-gray-300 rounded">
                        @error('jam_mulai')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Jam Selesai</label>
                        <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}"
                               class="w-full border-gray-300 rounded">
                        @error('jam_selesai')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Keperluan</label>
                    <textarea name="keperluan" rows="3" class="w-full border-gray-300 rounded">{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                        Kirim Pengajuan
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="px-4 py-2 border rounded">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>