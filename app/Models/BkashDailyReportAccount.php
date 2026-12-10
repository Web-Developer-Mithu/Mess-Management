<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashDailyReportAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_report_id',
        'account_name',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function report()
    {
        return $this->belongsTo(BkashDailyReport::class, 'daily_report_id');
    }
}
