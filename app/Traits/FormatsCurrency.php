<?php

namespace App\Traits;

trait FormatsCurrency
{
    public function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function generateInvoiceCode(int $orderId): string
    {
        return 'INV-PRT-' . date('Ymd') . '-' . str_pad((string)$orderId, 4, '0', STR_PAD_LEFT);
    }
}
