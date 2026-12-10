<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $fillable = ['name', 'type', 'base_rate', 'contact'];

    protected function casts(): array
    {
        return ['base_rate' => 'decimal:2'];
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }
}
