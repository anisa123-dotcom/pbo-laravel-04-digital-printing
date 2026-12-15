<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Pesanan Cetak & Kalkulator Harga Otomatis
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-500 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium text-sm text-gray-700">Jenis Produk Cetak</label>
                        <select name="product_id" id="product_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->nama_produk }} ({{ $product->category->nama_kategori }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Pilihan Bahan Kertas / Roll</label>
                        <select name="material_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @foreach ($materials as $material)
                                <option value="{{ $material->id }}">
                                    {{ $material->nama_bahan }} — Rp {{ number_format($material->harga_per_unit, 0, ',', '.') }}/{{ $material->satuan }} (Stok: {{ $material->stok_tersedia }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Jumlah Cetak (Qty)</label>
                        <input type="number" name="qty" value="{{ old('qty', 1) }}" min="1" class="mt-1 block w-full rounded-md border-gray-300" required>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Target Deadline Selesai</label>
                        <input type="date" name="deadline_selesai" value="{{ old('deadline_selesai', date('Y-m-d', strtotime('+2 days'))) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Panjang (cm) — Khusus Spanduk/Banner</label>
                        <input type="number" step="0.1" name="panjang_cm" value="{{ old('panjang_cm', 200) }}" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Lebar (cm) — Khusus Spanduk/Banner</label>
                        <input type="number" step="0.1" name="lebar_cm" value="{{ old('lebar_cm', 100) }}" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Opsi Finishing Tambahan</label>
                        <div class="mt-2 space-x-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="laminasi" value="1" class="rounded border-gray-300">
                                <span class="ml-2 text-sm">Laminasi (Offset)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="bolak_balik" value="1" class="rounded border-gray-300">
                                <span class="ml-2 text-sm">Cetak 2 Sisi (Digital)</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-medium text-sm text-gray-700">Upload File Desain (PDF/JPG/PNG/ZIP)</label>
                        <input type="file" name="file_desain" class="mt-1 block w-full text-sm text-gray-600">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block font-medium text-sm text-gray-700">Catatan Desain / Finishing</label>
                    <textarea name="catatan" rows="2" class="mt-1 block w-full rounded-md border-gray-300" placeholder="Contoh: Tambah mata ayam tiap sudut...">{{ old('catatan') }}</textarea>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                        Hitung Otomatis & Buat Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
