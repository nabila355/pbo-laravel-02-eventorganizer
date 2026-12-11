<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    public const TYPES = [
        'stage' => ['label' => 'Panggung', 'unit' => 'jam'],
        'catering' => ['label' => 'Katering', 'unit' => 'porsi'],
        'decoration' => ['label' => 'Dekorasi', 'unit' => 'm²'],
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type]['label'] ?? $this->type;
    }

    public function getUnitLabelAttribute(): string
    {
        return self::TYPES[$this->type]['unit'] ?? 'unit';
    }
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
