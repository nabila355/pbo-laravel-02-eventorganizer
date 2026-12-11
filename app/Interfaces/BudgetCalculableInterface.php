<?php

namespace App\Interfaces;

interface BudgetCalculableInterface
{
    public function calculateCost(): float;
}
