<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nota / Invoice: {{ $summary['kode_invoice'] }}</h2>
            <button onclick="window.print()" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Cetak Nota</button>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow">
            <div class="grid grid-cols-2 gap-4 border-b pb-4 mb-4 text-sm">
                <div>
                    <p class="text-gray-500">Pelanggan:</p>
                    <p class="font-bold text-lg">{{ $summary['pelanggan'] }}</p>
                    <p>Tanggal Order: {{ $summary['tanggal'] }}</p>
                    <p>Deadline: {{ $order->deadline_selesai }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-500">Status Produksi:</p>
                    <p class="font-bold text-indigo-600 text-lg">{{ $order->status_produksi }}</p>
                    <p>Pembayaran: <span class="font-semibold">{{ $order->status_pembayaran }}</span></p>
                </div>
            </div>

            <table class="w-full text-left border-collapse mb-6 text-sm">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-2">Produk Cetak</th>
                        <th class="p-2">Bahan</th>
                        <th class="p-2">Dimensi</th>
                        <th class="p-2">Qty</th>
                        <th class="p-2 text-right">Subtotal (Termasuk PPN 11%)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-b">
                            <td class="p-2 font-medium">{{ $item->product->nama_produk }}</td>
                            <td class="p-2">{{ $item->material->nama_bahan }}</td>
                            <td class="p-2">{{ $item->panjang_cm ? $item->panjang_cm.' x '.$item->lebar_cm.' cm' : 'Standar' }}</td>
                            <td class="p-2">{{ $item->qty }}</td>
                            <td class="p-2 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right text-xl font-bold text-gray-800">
                Total Tagihan: {{ $summary['total_tagihan'] }}
            </div>

            @if(Auth::user()->role === 'admin')
                <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="mt-6 pt-4 border-t flex flex-wrap gap-4 items-end">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs text-gray-600">Update Status Produksi</label>
                        <select name="status_produksi" class="rounded-md border-gray-300 text-sm">
                            @foreach(['Pending', 'Desain', 'Cetak', 'Finishing', 'Selesai'] as $st)
                                <option value="{{ $st }}" {{ $order->status_produksi == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600">Status Pembayaran</label>
                        <select name="status_pembayaran" class="rounded-md border-gray-300 text-sm">
                            <option value="Belum Lunas" {{ $order->status_pembayaran == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Lunas" {{ $order->status_pembayaran == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-md">Simpan Perubahan</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
