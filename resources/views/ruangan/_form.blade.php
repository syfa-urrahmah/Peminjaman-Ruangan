@csrf
<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium">Kategori</label>
        <select name="kategori_id" class="w-full border-gray-300 rounded">
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $ruangan->kategori_id ?? '') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium">Nama Ruangan</label>
        <input type="text" name="nama" value="{{ old('nama', $ruangan->nama ?? '') }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm font-medium">Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $ruangan->lokasi ?? '') }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm font-medium">Kapasitas</label>
        <input type="number" name="kapasitas" value="{{ old('kapasitas', $ruangan->kapasitas ?? '') }}" class="w-full border-gray-300 rounded">
    </div>
    <div>
        <label class="block text-sm font-medium">Fasilitas</label>
        <textarea name="fasilitas" rows="2" class="w-full border-gray-300 rounded">{{ old('fasilitas', $ruangan->fasilitas ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium">Foto</label>
        <input type="file" name="foto" accept="image/*">
        @if (!empty($ruangan->foto))
            <img src="{{ asset('storage/' . $ruangan->foto) }}" class="h-20 mt-2 rounded">
        @endif
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $ruangan->aktif ?? true))> Ruangan aktif
    </label>
    <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Simpan</button>
</div>