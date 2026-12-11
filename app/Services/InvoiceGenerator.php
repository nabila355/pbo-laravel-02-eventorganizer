<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Invoice;
use App\Traits\HasInvoiceNumber;

class InvoiceGenerator
{
    use HasInvoiceNumber;

    public function generate(Event $event, float $total): Invoice
    {
        $sequence = $event->invoices()->count() + 1;

        return Invoice::create([
            'event_id' => $event->id,
            'invoice_number' => $this->generateInvoiceNumber($event->id, $sequence),
            'total' => $total,
            'status' => 'unpaid',
            'issued_at' => now(),
        ]);
    }
}
