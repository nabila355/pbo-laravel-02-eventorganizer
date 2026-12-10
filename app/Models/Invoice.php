<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = ['event_id', 'invoice_number', 'total', 'status', 'issued_at'];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'issued_at' => 'date',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
