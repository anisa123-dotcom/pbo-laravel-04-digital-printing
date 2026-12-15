<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Domain\OffsetPrint;
use App\Domain\LargeFormatPrint;
use App\Exceptions\InvalidPrintDimensionException;

class PrintJobTest extends TestCase
{
    public function test_offset_print_calculates_plate_fee_and_discount_correctly(): void
    {
        $offset = new OffsetPrint('Brosur Lipat', 1000, 1000, 150000, false);
        $this->assertEquals(1165500.0, $offset->calculateTotalCost());
    }

    public function test_large_format_print_calculates_area_and_eyelets(): void
    {
        $banner = new LargeFormatPrint('Spanduk Toko', 1, 25000, 200, 100, 4);
        $this->assertEquals(59940.0, $banner->calculateTotalCost());
    }

    public function test_invalid_dimension_throws_custom_exception(): void
    {
        $this->expectException(InvalidPrintDimensionException::class);
        new LargeFormatPrint('Spanduk Error', 1, 25000, 0, 100);
    }
}
