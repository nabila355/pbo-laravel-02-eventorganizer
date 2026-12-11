<?php

namespace App\Services;

use App\Exceptions\BudgetExceededException;
use App\Interfaces\BudgetCalculableInterface;
use Illuminate\Support\Facades\Log;

class BudgetCalculator
{
    /** @var BudgetCalculableInterface[] */
    private array $items = [];
    private float $budgetLimit;

    public function __construct(float $budgetLimit)
    {
        $this->budgetLimit = $budgetLimit;
    }

    public function addItem(BudgetCalculableInterface $item): void
    {
        $this->items[] = $item;
    }

    public function getTotal(): float
    {
        $total = 0;

        foreach ($this->items as $item) {
            $total += $item->calculateCost(); // polymorphism
        }

        return $total;
    }

    public function getRemaining(): float
    {
        return $this->budgetLimit - $this->getTotal();
    }

    public function validate(): void
    {
        if ($this->getTotal() > $this->budgetLimit) {
            throw new BudgetExceededException($this->budgetLimit, $this->getTotal());
        }
    }

    // Dipanggil otomatis saat objek dihapus dari memori
    public function __destruct()
    {
        Log::info('BudgetCalculator selesai dipakai dan dihapus dari memori.');
    }
}
