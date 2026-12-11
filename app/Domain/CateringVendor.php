<?php

namespace App\Domain;

class CateringVendor extends EventVendor
{
    private int $portions;

    public function __construct(string $name, float $baseRate, int $portions)
    {
        parent::__construct($name, $baseRate);
        $this->portions = $portions;
    }

    public function getPortions(): int
    {
        return $this->portions;
    }

    // Katering dihitung per porsi
    public function calculateCost(): float
    {
        return $this->baseRate * $this->portions;
    }

    public function getType(): string
    {
        return 'Katering';
    }
}
