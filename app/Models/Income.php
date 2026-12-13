<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Income extends Model
{
    protected $fillable = [
        'income_type',
        'source',
        'amount',
        'note',
        'received_on',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'received_on' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
