<?php

namespace App\Traits;

trait HasInvoiceNumber
{
    // Format: INV-20261210-0001-01 (tanggal, id event, urutan invoice)
    public function generateInvoiceNumber(int $eventId, int $sequence = 1): string
    {
        return sprintf('INV-%s-%04d-%02d', date('Ymd'), $eventId, $sequence);
    }
}
