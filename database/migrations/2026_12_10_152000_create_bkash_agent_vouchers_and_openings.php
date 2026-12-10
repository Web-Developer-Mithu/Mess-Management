<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bkash_agent_accounts', function (Blueprint $table) {
            $table->boolean('is_hand_cash')->default(false)->after('account_type');
        });

        Schema::create('bkash_agent_openings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->date('opening_date');
            $table->decimal('opening_receivable', 15, 2)->default(0);
            $table->decimal('opening_payable', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('bkash_agent_opening_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opening_id')->constrained('bkash_agent_openings')->cascadeOnDelete();
            $table->foreignId('account_id')->constrained('bkash_agent_accounts')->cascadeOnDelete();
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['opening_id', 'account_id'], 'bkash_opening_account_unique');
        });

        Schema::create('bkash_agent_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $table->date('entry_date');
            $table->string('transaction_type', 40);
            $table->foreignId('head_id')->nullable()->constrained('bkash_agent_accounts')->restrictOnDelete();
            $table->foreignId('counter_head_id')->nullable()->constrained('bkash_agent_accounts')->restrictOnDelete();
            $table->foreignId('party_id')->nullable()->constrained('bkash_agent_parties')->restrictOnDelete();
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['agent_id', 'entry_date', 'id'], 'bkash_voucher_agent_date_index');
        });

        Schema::table('bkash_agent_ledger_entries', function (Blueprint $table) {
            $table->foreignId('voucher_id')->nullable()->unique()
                ->constrained('bkash_agent_vouchers')
                ->cascadeOnDelete();
        });

        $today = now()->toDateString();
        $agents = DB::table('users')->where('role', 'bkash_agent')->orderBy('id')->get();

        foreach ($agents as $agent) {
            $cashAccountId = DB::table('bkash_agent_accounts')
                ->where('agent_id', $agent->id)
                ->where('is_hand_cash', true)
                ->value('id');

            if (! $cashAccountId) {
                $cashAccountId = DB::table('bkash_agent_accounts')->insertGetId([
                    'agent_id' => $agent->id,
                    'account_name' => 'হ্যান্ডক্যাশ',
                    'account_number' => 'HAND-CASH-'.$agent->id,
                    'account_type' => 'cash',
                    'is_hand_cash' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $latestReport = DB::table('bkash_daily_reports')
                ->where('agent_id', $agent->id)
                ->orderByDesc('report_date')
                ->orderByDesc('id')
                ->first();

            if (! $latestReport) {
                continue;
            }

            $partyEntries = DB::table('bkash_agent_ledger_entries')
                ->join('bkash_agent_parties', 'bkash_agent_parties.id', '=', 'bkash_agent_ledger_entries.party_id')
                ->where('bkash_agent_parties.agent_id', $agent->id)
                ->whereDate('bkash_agent_ledger_entries.entry_date', '<=', $today)
                ->get(['bkash_agent_ledger_entries.transaction_type', 'bkash_agent_ledger_entries.amount']);
            $openingReceivable = 0;
            $openingPayable = 0;

            foreach ($partyEntries as $entry) {
                $amount = $this->toMinorUnits($entry->amount);
                if (str_starts_with($entry->transaction_type, 'receivable_')) {
                    $openingReceivable += str_ends_with($entry->transaction_type, '_increase') ? $amount : -$amount;
                } else {
                    $openingPayable += str_ends_with($entry->transaction_type, '_increase') ? $amount : -$amount;
                }
            }

            $openingId = DB::table('bkash_agent_openings')->insertGetId([
                'agent_id' => $agent->id,
                'opening_date' => $today,
                'opening_receivable' => $this->toDecimal($openingReceivable),
                'opening_payable' => $this->toDecimal($openingPayable),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $accounts = DB::table('bkash_agent_accounts')
                ->where('agent_id', $agent->id)
                ->orderBy('id')
                ->get();

            foreach ($accounts as $account) {
                $amount = 0;
                if ((int) $account->id === (int) $cashAccountId) {
                    $amount = $this->toMinorUnits($latestReport->hand_cash);
                } elseif ($account->account_type !== 'liability') {
                    $amount = $this->accountBalanceAt($account->id, $agent->id, $latestReport->report_date);
                }

                DB::table('bkash_agent_opening_balances')->insert([
                    'opening_id' => $openingId,
                    'account_id' => $account->id,
                    'amount' => $this->toDecimal($amount),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('bkash_agent_ledger_entries', function (Blueprint $table) {
            $table->dropForeign(['voucher_id']);
            $table->dropUnique(['voucher_id']);
            $table->dropColumn('voucher_id');
        });

        Schema::dropIfExists('bkash_agent_vouchers');
        Schema::dropIfExists('bkash_agent_opening_balances');
        Schema::dropIfExists('bkash_agent_openings');

        DB::table('bkash_agent_accounts')->where('is_hand_cash', true)->delete();

        Schema::table('bkash_agent_accounts', function (Blueprint $table) {
            $table->dropColumn('is_hand_cash');
        });
    }

    private function accountBalanceAt(int $accountId, int $agentId, string $date): int
    {
        $amount = DB::table('bkash_daily_report_accounts')
            ->join('bkash_daily_reports', 'bkash_daily_reports.id', '=', 'bkash_daily_report_accounts.daily_report_id')
            ->where('bkash_daily_reports.agent_id', $agentId)
            ->where('bkash_daily_report_accounts.agent_account_id', $accountId)
            ->whereDate('bkash_daily_reports.report_date', '<=', $date)
            ->orderByDesc('bkash_daily_reports.report_date')
            ->orderByDesc('bkash_daily_reports.id')
            ->value('bkash_daily_report_accounts.amount');

        return $this->toMinorUnits($amount ?? 0);
    }

    private function toMinorUnits($amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }

    private function toDecimal(int $amount): string
    {
        $sign = $amount < 0 ? '-' : '';
        $absoluteAmount = abs($amount);

        return $sign.intdiv($absoluteAmount, 100).'.'.str_pad((string) ($absoluteAmount % 100), 2, '0', STR_PAD_LEFT);
    }
};
