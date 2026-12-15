<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Stok Bahan Kertas & Roll</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Tambah Bahan Baru</h3>
            <form action="{{ route('materials.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                @csrf
                <input type="text" name="nama_bahan" placeholder="Nama Bahan" class="rounded-md border-gray-300 text-sm" required>
                <input type="number" name="harga_per_unit" placeholder="Harga per Unit" class="rounded-md border-gray-300 text-sm" required>
                <input type="number" step="0.1" name="stok_tersedia" placeholder="Stok Awal" class="rounded-md border-gray-300 text-sm" required>
                <select name="satuan" class="rounded-md border-gray-300 text-sm">
                    <option value="lembar">Lembar</option>
                    <option value="meter">Meter</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">Tambah</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Nama Bahan</th>
                        <th class="py-2">Harga / Unit</th>
                        <th class="py-2">Stok Tersedia</th>
                        <th class="py-2">Satuan</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materials as $m)
                        <tr class="border-b">
                            <td class="py-2 font-medium">{{ $m->nama_bahan }}</td>
                            <td class="py-2">Rp {{ number_format($m->harga_per_unit, 0, ',', '.') }}</td>
                            <td class="py-2">{{ $m->stok_tersedia }}</td>
                            <td class="py-2">{{ $m->satuan }}</td>
                            <td class="py-2">
                                <form action="{{ route('materials.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus bahan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
