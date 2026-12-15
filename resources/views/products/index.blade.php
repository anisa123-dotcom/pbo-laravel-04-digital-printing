<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Produk Percetakan</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="font-semibold mb-3">Tambah Produk Cetak</h3>
            <form action="{{ route('products.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                @csrf
                <select name="category_id" class="rounded-md border-gray-300 text-sm" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="text" name="nama_produk" placeholder="Nama Produk" class="rounded-md border-gray-300 text-sm" required>
                <input type="number" name="harga_dasar" placeholder="Biaya Plat / Setup" class="rounded-md border-gray-300 text-sm" required>
                <input type="number" name="minimal_order" placeholder="Min. Order" value="1" class="rounded-md border-gray-300 text-sm" required>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md">Simpan</button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-lg shadow">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2">Nama Produk</th>
                        <th class="py-2">Kategori</th>
                        <th class="py-2">Biaya Plat / Dasar</th>
                        <th class="py-2">Min. Order</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        <tr class="border-b">
                            <td class="py-2 font-medium">{{ $p->nama_produk }}</td>
                            <td class="py-2">{{ $p->category->nama_kategori }}</td>
                            <td class="py-2">Rp {{ number_format($p->harga_dasar, 0, ',', '.') }}</td>
                            <td class="py-2">{{ $p->minimal_order }}</td>
                            <td class="py-2">
                                <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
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
