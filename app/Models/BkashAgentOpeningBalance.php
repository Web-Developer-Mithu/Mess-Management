<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BkashAgentOpeningBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'opening_id',
        'account_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function opening(): BelongsTo
    {
        return $this->belongsTo(BkashAgentOpening::class, 'opening_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(BkashAgentAccount::class, 'account_id');
    }
}
