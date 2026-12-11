<?php

namespace App\Services;

use App\Domain\FixedCostItem;
use App\Models\Budget;
use App\Models\Event;
use App\Models\Vendor;

class EventBudgetService
{
    /**
     * Tambah vendor ke anggaran event.
     * @throws \App\Exceptions\BudgetExceededException jika melebihi anggaran
     */
    public function addVendor(Event $event, Vendor $vendor, int $quantity, string $itemName): Budget
    {
        $calculator = $this->buildCalculator($event);

        // Polymorphism: StageVendor atau CateringVendor, dihitung berbeda
        $newItem = VendorFactory::make($vendor, $quantity);
        $calculator->addItem($newItem);

        $calculator->validate(); // lempar exception kalau melebihi anggaran

        return $event->budgets()->create([
            'vendor_id' => $vendor->id,
            'item_name' => $itemName,
            'quantity' => $quantity,
            'cost' => $newItem->calculateCost(),
        ]);
    }

    public function summary(Event $event): array
    {
        $calculator = $this->buildCalculator($event);
        $limit = (float) $event->budget_limit;
        $total = $calculator->getTotal();

        return [
            'limit' => $limit,
            'total' => $total,
            'remaining' => $calculator->getRemaining(),
            'percent' => $limit > 0 ? min(100, (int) round($total / $limit * 100)) : 0,
        ];
    }

    private function buildCalculator(Event $event): BudgetCalculator
    {
        $calculator = new BudgetCalculator((float) $event->budget_limit);

        foreach ($event->budgets()->get() as $budget) {
            $calculator->addItem(new FixedCostItem((float) $budget->cost));
        }

        return $calculator;
    }
}
