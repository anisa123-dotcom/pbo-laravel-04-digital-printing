<?php

namespace App\Interfaces;

interface CostEstimatorInterface
{
    public function calculateTotalCost(): float;
    public function getCostBreakdown(): array;
    public function estimateProductionDays(): int;
}
