<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashDailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'agent_id',
        'report_date',
        'capital_deposit',
        'capital_withdrawal',
        'hand_cash',
        'hand_cash_capital_added',
        'hand_cash_capital_withdrawn',
        'notes',
    ];

    protected $casts = [
        'report_date' => 'date',
        'capital_deposit' => 'decimal:2',
        'capital_withdrawal' => 'decimal:2',
        'hand_cash' => 'decimal:2',
        'hand_cash_capital_added' => 'decimal:2',
        'hand_cash_capital_withdrawn' => 'decimal:2',
    ];

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function accounts()
    {
        return $this->hasMany(BkashDailyReportAccount::class, 'daily_report_id');
    }

    public function dues()
    {
        return $this->hasMany(BkashDailyReportDue::class, 'daily_report_id');
    }

    public function totalAccountBalance(): float
    {
        return $this->totalAccountBalanceInMinorUnits() / 100;
    }

    public function closingBalance(): float
    {
        return $this->closingBalanceInMinorUnits() / 100;
    }

    public function closingBalanceInMinorUnits(): int
    {
        return $this->totalAccountBalanceInMinorUnits() + self::toMinorUnits($this->hand_cash);
    }

    public function netAssetsInMinorUnits(): int
    {
        return $this->closingBalanceInMinorUnits() + $this->netDuesInMinorUnits();
    }

    public function dailyProfit(?self $previousReport): float
    {
        return $this->dailyProfitInMinorUnits($previousReport) / 100;
    }

    private function totalAccountBalanceInMinorUnits(): int
    {
        return $this->accounts->sum(fn (BkashDailyReportAccount $account) => self::toMinorUnits($account->amount));
    }

    private function dailyProfitInMinorUnits(?self $previousReport): int
    {
        return $this->netAssetsInMinorUnits()
            - ($previousReport ? $previousReport->netAssetsInMinorUnits() : 0)
            - self::toMinorUnits($this->capital_deposit)
            + self::toMinorUnits($this->capital_withdrawal);
    }

    private function netDuesInMinorUnits(): int
    {
        return $this->dues->sum(fn (BkashDailyReportDue $due) => self::toMinorUnits($due->amount)
            * ($due->direction === 'receivable' ? 1 : -1));
    }

    public static function toMinorUnits($amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
