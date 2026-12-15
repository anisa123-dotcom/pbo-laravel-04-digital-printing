<?php

namespace App\Services;

use App\Domain\PrintJob;
use App\Domain\OffsetPrint;
use App\Domain\LargeFormatPrint;
use App\Domain\DigitalSheetPrint;
use App\Models\PaperMaterial;
use App\Models\PrintProduct;
use App\Exceptions\InsufficientMaterialStockException;
use App\Traits\FormatsCurrency;

class OrderPricingService
{
    use FormatsCurrency;

    public function createPrintJobInstance(PrintProduct $product, PaperMaterial $material, array $input): PrintJob
    {
        $qty = (int) $input['qty'];
        $categoryType = $product->category->tipe_kalkulasi;

        $neededMaterial = $qty;
        if ($categoryType === 'large_format') {
            $area = max(1.0, PrintJob::convertCmToMeter((float)($input['panjang_cm'] ?? 0)) * PrintJob::convertCmToMeter((float)($input['lebar_cm'] ?? 0)));
            $neededMaterial = $area * $qty;
        }

        if ($material->stok_tersedia < $neededMaterial) {
            throw new InsufficientMaterialStockException(
                $material->nama_bahan,
                $neededMaterial,
                $material->stok_tersedia
            );
        }

        return match ($categoryType) {
            'offset' => new OffsetPrint(
                $product->nama_produk,
                $qty,
                $material->harga_per_unit,
                $product->harga_dasar,
                (bool) ($input['laminasi'] ?? false)
            ),
            'large_format' => new LargeFormatPrint(
                $product->nama_produk,
                $qty,
                $material->harga_per_unit,
                (float) ($input['panjang_cm'] ?? 0),
                (float) ($input['lebar_cm'] ?? 0),
                (int) ($input['mata_ayam'] ?? 4)
            ),
            default => new DigitalSheetPrint(
                $product->nama_produk,
                $qty,
                $material->harga_per_unit,
                (bool) ($input['bolak_balik'] ?? false)
            ),
        };
    }
}
