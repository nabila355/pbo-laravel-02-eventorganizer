<?php

namespace Tests\Unit;

use App\Domain\CateringVendor;
use App\Domain\StageVendor;
use App\Exceptions\BudgetExceededException;
use App\Services\BudgetCalculator;
use Tests\TestCase;

class BudgetCalculatorTest extends TestCase
{
    public function test_total_dan_sisa_anggaran_dihitung_benar(): void
    {
        $calculator = new BudgetCalculator(8000000);
        $calculator->addItem(new StageVendor('Panggung Jaya', 500000, 6));      // 3.000.000
        $calculator->addItem(new CateringVendor('Katering Lezat', 35000, 100)); // 3.500.000

        $this->assertEquals(6500000, $calculator->getTotal());
        $this->assertEquals(1500000, $calculator->getRemaining());
    }

    public function test_validasi_lolos_jika_masih_dalam_anggaran(): void
    {
        $calculator = new BudgetCalculator(8000000);
        $calculator->addItem(new StageVendor('Panggung Jaya', 500000, 6));

        $calculator->validate();

        $this->assertGreaterThanOrEqual(0, $calculator->getRemaining());
    }

    public function test_melebihi_anggaran_melempar_custom_exception(): void
    {
        $calculator = new BudgetCalculator(8000000);
        $calculator->addItem(new StageVendor('Panggung Jaya', 500000, 6));      // 3.000.000
        $calculator->addItem(new CateringVendor('Katering Lezat', 35000, 200)); // 7.000.000

        try {
            $calculator->validate();
            $this->fail('BudgetExceededException seharusnya dilempar.');
        } catch (BudgetExceededException $e) {
            $this->assertEquals(2000000, $e->getExcess());
            $this->assertStringContainsString('melebihi anggaran', $e->getMessage());
        }
    }
}
