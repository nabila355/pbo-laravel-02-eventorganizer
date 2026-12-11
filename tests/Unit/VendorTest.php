<?php

namespace Tests\Unit;

use App\Domain\CateringVendor;
use App\Domain\EventVendor;
use App\Domain\StageVendor;
use InvalidArgumentException;
use Tests\TestCase;

class VendorTest extends TestCase
{
    public function test_decoration_vendor_dihitung_per_meter_persegi(): void
    {
        $vendor = new \App\Domain\DecorationVendor('Dekor Cantik', 150000, 10);

        $this->assertEquals(1500000, $vendor->calculateCost());
        $this->assertSame('Dekorasi', $vendor->getType());
    }
    public function test_stage_vendor_dihitung_per_jam(): void
    {
        $vendor = new StageVendor('Panggung Jaya', 500000, 6);

        $this->assertEquals(3000000, $vendor->calculateCost());
    }

    public function test_catering_vendor_dihitung_per_porsi(): void
    {
        $vendor = new CateringVendor('Katering Lezat', 35000, 200);

        $this->assertEquals(7000000, $vendor->calculateCost());
    }

    public function test_polymorphism_child_class_bisa_diperlakukan_sebagai_parent(): void
    {
        $vendors = [
            new StageVendor('Panggung Jaya', 500000, 2),
            new CateringVendor('Katering Lezat', 35000, 100),
        ];

        $total = 0;
        foreach ($vendors as $vendor) {
            $this->assertInstanceOf(EventVendor::class, $vendor);
            $total += $vendor->calculateCost();
        }

        $this->assertEquals(4500000, $total);
    }

    public function test_tarif_negatif_ditolak_oleh_encapsulation(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new StageVendor('Panggung Jaya', -1000, 2);
    }

    public function test_ringkasan_memakai_format_rupiah(): void
    {
        $vendor = new StageVendor('Panggung Jaya', 500000, 6);

        $this->assertStringContainsString('Rp 3.000.000', $vendor->getSummary());
        $this->assertStringContainsString('Panggung', $vendor->getSummary());
    }
}
