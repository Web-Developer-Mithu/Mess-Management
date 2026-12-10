<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashDailyReportDue extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'party_name',
        'direction',
        'amount',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function report()
    {
        return $this->belongsTo(BkashDailyReport::class, 'daily_report_id');
    }
}
