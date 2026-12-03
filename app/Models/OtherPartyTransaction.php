<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtherPartyTransaction extends Model
{
    use HasFactory;

    public const TYPE_EXPENSE = 'expense';
    public const TYPE_RECEIVE = 'receive';

    protected $fillable = [
        'other_party_account_id',
        'type',
        'category',
        'amount',
        'transaction_date',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(OtherPartyAccount::class, 'other_party_account_id');
    }
}

