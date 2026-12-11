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

    public const CATEGORY_REGULAR = 'regular';

    public const CATEGORY_DELAYED = 'delayed';

    public const CATEGORY_UNCERTAIN = 'uncertain';

    public const CATEGORY_CLOSED = 'closed';

    public const EDITABLE_CATEGORIES = [
        self::CATEGORY_REGULAR => 'Regular',
        self::CATEGORY_DELAYED => 'Delayed',
        self::CATEGORY_UNCERTAIN => 'Uncertain',
    ];

    public const CATEGORY_LABELS = [
        self::CATEGORY_REGULAR => 'Regular',
        self::CATEGORY_CLOSED => 'Closed',
        self::CATEGORY_DELAYED => 'Delayed',
        self::CATEGORY_UNCERTAIN => 'Uncertain',
    ];

    protected $fillable = [
        'type',
        'category',
        'is_pinned',
        'name',
        'address',
        'logo_path',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    public function transactions(): HasMany
    {
        return $this->hasMany(OtherPartyTransaction::class);
    }

    public function effectiveCategory(float $balance): string
    {
        return round($balance, 2) === 0.0 ? self::CATEGORY_CLOSED : $this->category;
    }
}
