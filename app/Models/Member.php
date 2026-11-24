<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Traits\BelongsToMess;

class Member extends Model
{
    use HasFactory, BelongsToMess, SoftDeletes;

    protected $fillable = [
        'name',
        'gender',
        'avatar_path',
        'avatar_url',
        'designation',
        'mess_role',
        'phone',
        'email',
        'blood_group',
        'nid_or_id',
        'room_no',
        'seat_no',
        'emergency_contact',
        'guardian_name',
        'home_district',
        'opening_balance',
        'status',
        'join_date',
        'mess_id',
        'user_id',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'join_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::created(function ($model) {
            ActivityLog::record($model, 'created');
        });

        static::updated(function ($model) {
            ActivityLog::record($model, 'updated');
        });

        static::deleted(function ($model) {
            ActivityLog::record($model, 'deleted');
        });

        static::restored(function ($model) {
            ActivityLog::record($model, 'restored');
        });
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return asset('storage/' . $this->avatar_path);
        }

        if (!empty($this->attributes['avatar_url'])) {
            return $this->attributes['avatar_url'];
        }

        $bg = $this->gender === 'female' ? 'ec4899' : '0f172a';
        $color = $this->gender === 'female' ? 'ffffff' : '38bdf8';

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=' . $bg . '&color=' . $color . '&size=128&bold=true';
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'female' => 'মহিলা (Female)',
            'other' => 'অন্যান্য (Other)',
            default => 'পুরুষ (Male)',
        };
    }

    public function getGenderIconAttribute(): string
    {
        return match ($this->gender) {
            'female' => '👩',
            'other' => '🧑',
            default => '👨',
        };
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function meals()
    {
        return $this->hasMany(Meal::class);
    }

    public function dailyMealEntries()
    {
        return $this->hasMany(DailyMealEntry::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
