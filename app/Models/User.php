<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    const ROLE_SUPER_ADMIN = 'super_admin';

    const ROLE_MESS_ADMIN = 'mess_admin';

    const ROLE_MEMBER = 'member';

    const ROLE_WRITER = 'writer';

    const ROLE_BKASH_AGENT = 'bkash_agent';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'mess_id',
        'member_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function mess()
    {
        return $this->belongsTo(Mess::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function isWriter(): bool
    {
        return $this->role === self::ROLE_WRITER;
    }

    public function isBkashAgent(): bool
    {
        return $this->role === self::ROLE_BKASH_AGENT;
    }

    public function writerProfile()
    {
        return $this->hasOne(WriterProfile::class);
    }

    public function bkashReports()
    {
        return $this->hasMany(BkashDailyReport::class, 'agent_id');
    }

    public function bkashAccounts()
    {
        return $this->hasMany(BkashAgentAccount::class, 'agent_id');
    }

    public function bkashParties(): HasMany
    {
        return $this->hasMany(BkashAgentParty::class, 'agent_id');
    }

    public function bkashSettings(): HasOne
    {
        return $this->hasOne(BkashAgentSetting::class, 'agent_id');
    }

    public function bkashOpening(): HasOne
    {
        return $this->hasOne(BkashAgentOpening::class, 'agent_id');
    }

    public function bkashVouchers(): HasMany
    {
        return $this->hasMany(BkashAgentVoucher::class, 'agent_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isMessAdmin(): bool
    {
        return $this->role === self::ROLE_MESS_ADMIN;
    }

    public function isMember(): bool
    {
        return $this->role === self::ROLE_MEMBER;
    }
}
