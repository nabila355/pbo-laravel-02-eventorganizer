<?php

namespace App\Services;

use App\Models\Event;

class ReportService
{
    public function generate(?string $from, ?string $to, ?string $status): array
    {
        $events = Event::with(['client', 'budgets', 'invoices'])
            ->when($from, fn($query, $value) => $query->whereDate('event_date', '>=', $value))
            ->when($to, fn($query, $value) => $query->whereDate('event_date', '<=', $value))
            ->when($status, fn($query, $value) => $query->where('status', $value))
            ->orderBy('event_date')
            ->get();

        $rows = $events->map(function (Event $event) {
            $paidInvoices = $event->invoices->where('status', 'paid');

            return [
                'event' => $event,
                'vendor_cost' => (float) $event->budgets->sum('cost'),
                'invoiced' => (float) $event->invoices->sum('total'),
                'paid' => (float) $paidInvoices->sum('total'),
                // Keuntungan = total tagihan - biaya vendor, hanya dari invoice lunas
                'profit' => (float) $paidInvoices->sum(fn($invoice) => $invoice->total - $invoice->subtotal),
            ];
        });

        return [
            'rows' => $rows,
            'totals' => [
                'vendor_cost' => $rows->sum('vendor_cost'),
                'invoiced' => $rows->sum('invoiced'),
                'paid' => $rows->sum('paid'),
                'profit' => $rows->sum('profit'),
            ],
        ];
    }
}
