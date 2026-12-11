<?php

namespace App\Exceptions;

use App\Support\CurrencyFormatter;
use Exception;

class BudgetExceededException extends Exception
{
    private float $limit;
    private float $total;

    public function __construct(float $limit, float $total)
    {
        $this->limit = $limit;
        $this->total = $total;

        parent::__construct(sprintf(
            'Total biaya %s melebihi anggaran %s.',
            CurrencyFormatter::rupiah($total),
            CurrencyFormatter::rupiah($limit)
        ));
    }

    public function getLimit(): float
    {
        return $this->limit;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getExcess(): float
    {
        return $this->total - $this->limit;
    }
}
