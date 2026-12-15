<?php

namespace App\Domain;

class DigitalSheetPrint extends PrintJob
{
    private bool $isDoubleSided;

    public function __construct(
        string $jobTitle,
        int $quantity,
        float $pricePerSheet,
        bool $isDoubleSided = false
    ) {
        parent::__construct($jobTitle, $quantity, $pricePerSheet);
        $this->isDoubleSided = $isDoubleSided;
    }

    public function calculateBaseProductionCost(): float
    {
        $multiplier = $this->isDoubleSided ? 1.8 : 1.0;
        return ($this->quantity * $this->materialPricePerUnit) * $multiplier;
    }

    public function estimateProductionDays(): int
    {
        return 1;
    }
}
