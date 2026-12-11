<?php

namespace App\Services;

use App\Domain\DecorationVendor;
use App\Domain\CateringVendor;
use App\Domain\EventVendor;
use App\Domain\StageVendor;
use App\Models\Vendor;
use InvalidArgumentException;

class VendorFactory
{
    // $quantity = jumlah jam (stage) atau jumlah porsi (catering)
    public static function make(Vendor $vendor, int $quantity): EventVendor
    {
        return match ($vendor->type) {
            'stage' => new StageVendor($vendor->name, (float) $vendor->base_rate, $quantity),
            'catering' => new CateringVendor($vendor->name, (float) $vendor->base_rate, $quantity),
            default => throw new InvalidArgumentException("Tipe vendor '{$vendor->type}' tidak dikenal."),
            'decoration' => new DecorationVendor($vendor->name, (float) $vendor->base_rate, $quantity),
        };
    }
}
