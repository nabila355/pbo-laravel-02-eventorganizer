<?php

namespace App\Domain;

class DecorationVendor extends EventVendor
{
    private int $areaSqm;

    public function __construct(string $name, float $baseRate, int $areaSqm)
    {
        parent::__construct($name, $baseRate);
        $this->areaSqm = $areaSqm;
    }

    public function getAreaSqm(): int
    {
        return $this->areaSqm;
    }

    // Dekorasi dihitung per meter persegi
    public function calculateCost(): float
    {
        return $this->baseRate * $this->areaSqm;
    }

    public function getType(): string
    {
        return 'Dekorasi';
    }
}
