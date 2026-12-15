<?php

namespace App\Exceptions;

use Exception;

class InvalidPrintDimensionException extends Exception
{
    public function __construct(string $detail = "Ukuran panjang/lebar atau jumlah cetak tidak valid (harus lebih dari 0).")
    {
        parent::__construct($detail);
    }
}
