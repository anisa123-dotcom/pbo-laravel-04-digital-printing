<?php

namespace App\Domain;

class OffsetPrint extends PrintJob
{
    private float $plateSetupFee;
    private bool $hasLamination;

    public function __construct(
        string $jobTitle,
        int $quantity,
        float $materialPricePerUnit,
        float $plateSetupFee = 150000,
        bool $hasLamination = false
    ) {
        parent::__construct($jobTitle, $quantity, $materialPricePerUnit);
        $this->plateSetupFee = $plateSetupFee;
        $this->hasLamination = $hasLamination;

        if ($quantity >= 1000) {
            $this->setDiscount(($quantity * $materialPricePerUnit) * 0.10);
        }
    }

    public function calculateBaseProductionCost(): float
    {
        $laminationCost = $this->hasLamination ? ($this->quantity * 350) : 0;
        return ($this->quantity * $this->materialPricePerUnit) + $this->plateSetupFee + $laminationCost;
    }

    public function estimateProductionDays(): int
    {
        return $this->quantity > 2000 ? 5 : 3;
    }
}
