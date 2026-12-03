<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OtherPartyAccount extends Model
{
    use HasFactory;

    public const TYPE_ORGANIZATION = 'organization';
    public const TYPE_PERSON = 'person';

    protected $fillable = [
        'type',
        'name',
        'address',
        'logo_path',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(OtherPartyTransaction::class);
    }
}

