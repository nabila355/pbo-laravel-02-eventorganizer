<?php

namespace App\Domain;

use App\Support\CurrencyFormatter;
use App\Interfaces\BudgetCalculableInterface;
use InvalidArgumentException;

abstract class EventVendor implements BudgetCalculableInterface
{
    protected string $name;
    protected float $baseRate;

    public function __construct(string $name, float $baseRate)
    {
        $this->name = $name;
        $this->setBaseRate($baseRate);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getBaseRate(): float
    {
        return $this->baseRate;
    }

    public function setBaseRate(float $baseRate): void
    {
        if ($baseRate < 0) {
            throw new InvalidArgumentException('Tarif dasar tidak boleh negatif.');
        }

        $this->baseRate = $baseRate;
    }

    // Wajib diimplementasikan oleh child class
    abstract public function getType(): string;

    public function getSummary(): string
    {
        return sprintf(
            '%s (%s) - Biaya: %s',
            $this->name,
            $this->getType(),
            CurrencyFormatter::rupiah($this->calculateCost())
        );
    }
}
