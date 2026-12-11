<?php

namespace App\Domain;

use App\Interfaces\BudgetCalculableInterface;

class FixedCostItem implements BudgetCalculableInterface
{
    public function __construct(private float $amount) {}

    public function calculateCost(): float
    {
        return $this->amount;
    }
}
