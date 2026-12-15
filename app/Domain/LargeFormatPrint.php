<?php

namespace App\Domain;

use App\Exceptions\InvalidPrintDimensionException;

class LargeFormatPrint extends PrintJob
{
    private float $lengthCm;
    private float $widthCm;
    private int $eyeletCount;

    public function __construct(
        string $jobTitle,
        int $quantity,
        float $pricePerSquareMeter,
        float $lengthCm,
        float $widthCm,
        int $eyeletCount = 4
    ) {
        parent::__construct($jobTitle, $quantity, $pricePerSquareMeter);

        if ($lengthCm <= 0 || $widthCm <= 0) {
            throw new InvalidPrintDimensionException("Panjang dan lebar spanduk/banner harus lebih dari 0 cm.");
        }

        $this->lengthCm = $lengthCm;
        $this->widthCm = $widthCm;
        $this->eyeletCount = $eyeletCount;
    }

    public function getAreaInSquareMeters(): float
    {
        $lengthM = self::convertCmToMeter($this->lengthCm);
        $widthM  = self::convertCmToMeter($this->widthCm);
        return max(1.0, $lengthM * $widthM);
    }

    public function calculateBaseProductionCost(): float
    {
        $area = $this->getAreaInSquareMeters();
        $finishingCost = $this->eyeletCount * 1000 * $this->quantity;
        return ($area * $this->materialPricePerUnit * $this->quantity) + $finishingCost;
    }

    public function estimateProductionDays(): int
    {
        return $this->quantity >= 10 ? 2 : 1;
    }
}
