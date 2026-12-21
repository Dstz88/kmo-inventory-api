<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'receipt_code',
    'delivery_note_number',
    'book_id',
    'received_by',
    'source',
    'received_date',
    'expected_qty',
    'physical_qty',
    'discrepancy',
    'promo_bonus_qty',
    'status',
    'notes',
])]
class StockReceipt extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'expected_qty' => 'integer',
            'physical_qty' => 'integer',
            'discrepancy' => 'integer',
            'promo_bonus_qty' => 'integer',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function archiveAllocation(): HasOne
    {
        return $this->hasOne(ArchiveAllocation::class);
    }
}
