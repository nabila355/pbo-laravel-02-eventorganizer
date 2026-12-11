<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Invoice;
use App\Traits\HasInvoiceNumber;

class InvoiceGenerator
{
    use HasInvoiceNumber;

    public function generate(Event $event, float $subtotal, int $marginPercent = 0): Invoice
    {
        $sequence = $event->invoices()->count() + 1;
        $total = $subtotal + ($subtotal * $marginPercent / 100);

        return Invoice::create([
            'event_id' => $event->id,
            'invoice_number' => $this->generateInvoiceNumber($event->id, $sequence),
            'subtotal' => $subtotal,
            'margin_percent' => $marginPercent,
            'total' => $total,
            'status' => 'unpaid',
            'issued_at' => now(),
        ]);
    }
}
