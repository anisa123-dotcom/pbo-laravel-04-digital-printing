<?php

namespace App\Exceptions;

use Exception;

class InsufficientMaterialStockException extends Exception
{
    public function __construct(string $materialName, float $requested, float $available)
    {
        $message = "Stok bahan '{$materialName}' tidak mencukupi. Diminta: {$requested}, Tersedia: {$available}.";
        parent::__construct($message);
    }
}
