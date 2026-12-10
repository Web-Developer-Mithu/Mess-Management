<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bkash_agent_parties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('phone', 32)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['agent_id', 'name'], 'bkash_party_agent_name_index');
        });

        Schema::create('bkash_agent_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('party_id')->constrained('bkash_agent_parties')->cascadeOnDelete();
            $table->date('entry_date');
            $table->string('transaction_type', 32);
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['party_id', 'entry_date'], 'bkash_ledger_party_date_index');
        });

        $partyIds = [];
        $previousBalances = [];
        $now = now()->toDateTimeString();

        DB::table('bkash_daily_reports')
            ->orderBy('agent_id')
            ->orderBy('report_date')
            ->orderBy('id')
            ->chunk(500, function ($reports) use (&$partyIds, &$previousBalances, $now) {
                foreach ($reports as $report) {
                    $agentId = (int) $report->agent_id;
                    $currentBalances = [];
                    $currentDescriptions = [];

                    foreach (DB::table('bkash_daily_report_dues')
                        ->where('daily_report_id', $report->id)
                        ->get() as $due) {
                        $name = trim($due->party_name);
                        if ($name === '' || ! in_array($due->direction, ['receivable', 'payable'], true)) {
                            continue;
                        }

                        $partyKey = $agentId.':'.mb_strtolower($name, 'UTF-8');
                        if (! isset($partyIds[$partyKey])) {
                            $partyIds[$partyKey] = DB::table('bkash_agent_parties')->insertGetId([
                                'agent_id' => $agentId,
                                'name' => $name,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }

                        $balanceKey = $partyIds[$partyKey].':'.$due->direction;
                        $amount = $this->toMinorUnits($due->amount);
                        $currentBalances[$balanceKey] = ($currentBalances[$balanceKey] ?? 0) + $amount;
                        if (trim((string) $due->notes) !== '') {
                            $currentDescriptions[$balanceKey][] = trim($due->notes);
                        }
                    }

                    $previous = $previousBalances[$agentId] ?? [];
                    foreach (array_unique(array_merge(array_keys($previous), array_keys($currentBalances))) as $balanceKey) {
                        $difference = ($currentBalances[$balanceKey] ?? 0) - ($previous[$balanceKey] ?? 0);
                        if ($difference === 0) {
                            continue;
                        }

                        [$partyId, $direction] = explode(':', $balanceKey, 2);
                        $type = $direction.($difference > 0 ? '_increase' : '_decrease');
                        DB::table('bkash_agent_ledger_entries')->insert([
                            'party_id' => (int) $partyId,
                            'entry_date' => $report->report_date,
                            'transaction_type' => $type,
                            'amount' => intdiv(abs($difference), 100).'.'.str_pad((string) (abs($difference) % 100), 2, '0', STR_PAD_LEFT),
                            'description' => implode(' · ', $currentDescriptions[$balanceKey] ?? ['আগের দৈনিক বাকি থেকে স্থানান্তর']),
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    $previousBalances[$agentId] = $currentBalances;
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('bkash_agent_ledger_entries');
        Schema::dropIfExists('bkash_agent_parties');
    }

    private function toMinorUnits($amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', (string) $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
};
