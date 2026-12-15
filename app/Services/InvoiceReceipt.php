<?php

namespace App\Services;

use App\Traits\FormatsCurrency;
use App\Models\Order;

final class InvoiceReceipt
{
    use FormatsCurrency;

    public function buildSummary(Order $order): array
    {
        return [
            'kode_invoice'   => $order->kode_invoice,
            'pelanggan'      => $order->user->name,
            'tanggal'        => $order->created_at->format('d M Y H:i'),
            'status'         => $order->status_produksi,
            'total_tagihan'  => $this->formatRupiah($order->total_harga),
            'jumlah_item'    => $order->items->count(),
        ];
    }
}
