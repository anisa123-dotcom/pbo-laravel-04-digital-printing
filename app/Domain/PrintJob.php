<?php

namespace App\Domain;

use App\Interfaces\CostEstimatorInterface;
use App\Exceptions\InvalidPrintDimensionException;

abstract class PrintJob implements CostEstimatorInterface
{
    private float $taxRate = 0.11;
    protected int $quantity;
    protected float $materialPricePerUnit;
    protected float $discount = 0;
    protected string $jobTitle;

    public function __construct(string $jobTitle, int $quantity, float $materialPricePerUnit)
    {
        if ($quantity <= 0 || $materialPricePerUnit < 0) {
            throw new InvalidPrintDimensionException("Jumlah cetak harus minimal 1 dan harga bahan tidak boleh negatif.");
        }

        $this->jobTitle = $jobTitle;
        $this->quantity = $quantity;
        $this->materialPricePerUnit = $materialPricePerUnit;
    }

    public function setDiscount(float $discount): void
    {
        $this->discount = max(0, $discount);
    }

    public function getDiscount(): float
    {
        return $this->discount;
    }

    public function getTaxRate(): float
    {
        return $this->taxRate;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public static function convertCmToMeter(float $cm): float
    {
        return round($cm / 100, 4);
    }

    abstract public function calculateBaseProductionCost(): float;
    abstract public function estimateProductionDays(): int;

    public function calculateTotalCost(): float
    {
        $baseCost = max(0, $this->calculateBaseProductionCost() - $this->discount);
        $tax = $baseCost * $this->taxRate;
        return round($baseCost + $tax, 2);
    }

    public function getCostBreakdown(): array
    {
        $base = $this->calculateBaseProductionCost();
        $afterDiscount = max(0, $base - $this->discount);
        $tax = $afterDiscount * $this->taxRate;

        return [
            'judul_pekerjaan' => $this->jobTitle,
            'qty'             => $this->quantity,
            'biaya_produksi'  => $base,
            'diskon'          => $this->discount,
            'ppn_11_persen'   => $tax,
            'total_akhir'     => round($afterDiscount + $tax, 2),
            'estimasi_hari'   => $this->estimateProductionDays(),
        ];
    }
}
