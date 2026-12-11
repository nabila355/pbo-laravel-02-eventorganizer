<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;

class DashboardStatsService
{
    public function stats(): array
    {
        return [
            'clients' => Client::count(),
            'vendors' => Vendor::count(),
            'events' => Event::count(),
            'paid_revenue' => (float) Invoice::where('status', 'paid')->sum('total'),
            'unpaid_total' => (float) Invoice::where('status', 'unpaid')->sum('total'),
            // Keuntungan = total tagihan - biaya vendor, hanya dari invoice yang sudah lunas
            'realized_profit' => (float) Invoice::where('status', 'paid')
                ->sum(DB::raw('total - subtotal')),
            'events_by_status' => Event::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray(),
            'upcoming_events' => $this->upcomingEvents(),
            'budget_alerts' => $this->budgetAlerts(),
        ];
    }

    private function upcomingEvents()
    {
        return Event::with('client')
            ->whereDate('event_date', '>=', today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('event_date')
            ->limit(5)
            ->get();
    }

    // Event yang pemakaian anggarannya sudah 80% atau lebih
    private function budgetAlerts(): array
    {
        return Event::withSum('budgets', 'cost')
            ->where('budget_limit', '>', 0)
            ->get()
            ->map(function (Event $event) {
                $used = (float) ($event->budgets_sum_cost ?? 0);

                return [
                    'event' => $event,
                    'used' => $used,
                    'percent' => (int) round($used / (float) $event->budget_limit * 100),
                ];
            })
            ->filter(fn($row) => $row['percent'] >= 80)
            ->sortByDesc('percent')
            ->values()
            ->all();
    }
}
