<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'shipment_code',
    'book_id',
    'created_by',
    'approved_by',
    'shipped_by',
    'destination',
    'qty',
    'promo_bonus_qty',
    'shipment_date',
    'payment_status',
    'status',
    'tracking_number',
    'check_title',
    'check_qty',
    'check_condition',
    'approved_at',
    'shipped_at',
    'notes',
])]
class Shipment extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'promo_bonus_qty' => 'integer',
            'shipment_date' => 'date',
            'check_title' => 'boolean',
            'check_qty' => 'boolean',
            'check_condition' => 'boolean',
            'approved_at' => 'datetime',
            'shipped_at' => 'datetime',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function shipper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'shipped_by');
    }

    public function returns(): HasMany
    {
        return $this->hasMany(BookReturn::class);
    }
}
