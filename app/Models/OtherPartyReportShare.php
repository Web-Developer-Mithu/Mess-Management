<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtherPartyReportShare extends Model
{
    use HasFactory;

    protected $fillable = [
        'other_party_account_id',
        'token',
        'filters',
        'snapshot_max_transaction_id',
        'max_views',
        'view_count',
        'allow_download',
        'allow_screenshot',
        'expires_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'allow_download' => 'boolean',
        'allow_screenshot' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(OtherPartyAccount::class, 'other_party_account_id');
    }
}

