<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bkash_agent_opening_party_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opening_id')->constrained('bkash_agent_openings')->cascadeOnDelete();
            $table->foreignId('party_id')->constrained('bkash_agent_parties')->cascadeOnDelete();
            $table->decimal('receivable', 15, 2)->default(0);
            $table->decimal('payable', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['opening_id', 'party_id'], 'bkash_opening_party_unique');
        });

        $openings = DB::table('bkash_agent_openings')->orderBy('id')->get();

        foreach ($openings as $opening) {
            $entries = DB::table('bkash_agent_ledger_entries')
                ->join('bkash_agent_parties', 'bkash_agent_parties.id', '=', 'bkash_agent_ledger_entries.party_id')
                ->where('bkash_agent_parties.agent_id', $opening->agent_id)
                ->whereNull('bkash_agent_ledger_entries.voucher_id')
                ->whereDate('bkash_agent_ledger_entries.entry_date', '<=', $opening->opening_date)
                ->get([
                    'bkash_agent_ledger_entries.party_id',
                    'bkash_agent_ledger_entries.transaction_type',
                    'bkash_agent_ledger_entries.amount',
                ]);
            $balances = [];

            foreach ($entries as $entry) {
                $partyId = (int) $entry->party_id;
                $balanceType = str_starts_with($entry->transaction_type, 'receivable_')
                    ? 'receivable'
                    : 'payable';
                $amount = $this->toMinorUnits($entry->amount);
                $effect = str_ends_with($entry->transaction_type, '_increase') ? $amount : -$amount;
                $balances[$partyId][$balanceType] = ($balances[$partyId][$balanceType] ?? 0) + $effect;
            }

            foreach ($balances as $partyId => $balance) {
                DB::table('bkash_agent_opening_party_balances')->insert([
                    'opening_id' => $opening->id,
                    'party_id' => $partyId,
                    'receivable' => $this->toDecimal($balance['receivable'] ?? 0),
                    'payable' => $this->toDecimal($balance['payable'] ?? 0),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bkash_agent_opening_party_balances');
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
