<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BkashAgentOpeningPartyBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'opening_id',
        'party_id',
        'receivable',
        'payable',
    ];

    protected $casts = [
        'receivable' => 'decimal:2',
        'payable' => 'decimal:2',
    ];

    public function opening(): BelongsTo
    {
        return $this->belongsTo(BkashAgentOpening::class, 'opening_id');
    }

    public function party(): BelongsTo
    {
        return $this->belongsTo(BkashAgentParty::class, 'party_id');
    }
}
