<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WriterPost extends Model
{
    use HasFactory;

    public const TYPE_POEM = 'poem';
    public const TYPE_BOOK = 'book';
    public const TYPE_STORY = 'story';
    public const TYPE_ARTICLE = 'article';

    protected $fillable = [
        'writer_profile_id',
        'type',
        'title',
        'category',
        'published_year',
        'content',
        'image_path',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function profile(): BelongsTo
    {
        return $this->belongsTo(WriterProfile::class, 'writer_profile_id');
    }
}

