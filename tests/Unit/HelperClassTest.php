<?php

namespace Tests\Unit;

use App\Services\InvoiceGenerator;
use App\Support\CurrencyFormatter;
use Tests\TestCase;

class HelperClassTest extends TestCase
{
    public function test_static_method_memformat_rupiah(): void
    {
        $this->assertSame('Rp 2.500.000', CurrencyFormatter::rupiah(2500000));
    }

    public function test_trait_membuat_nomor_invoice_dengan_format_benar(): void
    {
        $generator = new InvoiceGenerator();

        $this->assertSame(
            'INV-' . date('Ymd') . '-0001-02',
            $generator->generateInvoiceNumber(1, 2)
        );
    }
}
