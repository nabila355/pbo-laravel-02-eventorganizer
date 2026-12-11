<?php

namespace App\Domain;

class StageVendor extends EventVendor
{
    private int $hours;

    public function __construct(string $name, float $baseRate, int $hours)
    {
        parent::__construct($name, $baseRate);
        $this->hours = $hours;
    }

    public function getHours(): int
    {
        return $this->hours;
    }

    // Panggung dihitung per jam
    public function calculateCost(): float
    {
        return $this->baseRate * $this->hours;
    }

    public function getType(): string
    {
        return 'Panggung';
    }
}
