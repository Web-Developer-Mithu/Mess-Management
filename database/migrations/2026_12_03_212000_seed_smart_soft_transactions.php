<?php

use App\Models\OtherPartyAccount;
use App\Models\OtherPartyTransaction;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $account = OtherPartyAccount::firstOrCreate(
            ['name' => 'Smart Soft লিমিটেড'],
            ['type' => OtherPartyAccount::TYPE_ORGANIZATION]
        );

        if ($account->transactions()->exists()) {
            return;
        }

        $rows = [
            ['type' => OtherPartyTransaction::TYPE_RECEIVE, 'amount' => 42795, 'transaction_date' => null, 'note' => 'Rcv From Hasan Mahmud 60k-17205 (Previous Due 17205)'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 7182, 'transaction_date' => null, 'note' => '3ta Ai Kaosar Vai (21+10+23)'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 675, 'transaction_date' => null, 'note' => 'Naim Vai Doller 5'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 1580, 'transaction_date' => null, 'note' => 'Tehari And Payara'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 7000, 'transaction_date' => '2026-11-10', 'note' => 'Soykot 10.11.26 (20k) 7 Here 13 Website School'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 3700, 'transaction_date' => null, 'note' => 'Shohag Rana'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 40, 'transaction_date' => '2026-11-10', 'note' => 'Nasta (Muri) 10.11.26'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 150, 'transaction_date' => '2026-11-11', 'note' => '11.11.26 (payara)_'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 390, 'transaction_date' => null, 'note' => 'Parcel'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 880, 'transaction_date' => '2026-11-12', 'note' => '12.11.26 Tehari'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 3615, 'transaction_date' => null, 'note' => 'Glass'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 100, 'transaction_date' => null, 'note' => 'Nasta'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 800, 'transaction_date' => '2026-11-13', 'note' => '13.11.26 Stamp + Marker+ duster+ Transport'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 100, 'transaction_date' => null, 'note' => 'Pic'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 2220, 'transaction_date' => '2026-11-14', 'note' => '14.11.26 (Pen Holder+ Plate Matt)'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 200, 'transaction_date' => '2026-11-14', 'note' => '14.11.26 Payara'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 50, 'transaction_date' => null, 'note' => 'Nasta'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 210, 'transaction_date' => '2026-11-15', 'note' => 'Puri 15.11.26'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 2300, 'transaction_date' => '2026-11-16', 'note' => 'Porda Bill (16.11.26)'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 300, 'transaction_date' => null, 'note' => 'Adut Report Transport'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 14950, 'transaction_date' => null, 'note' => 'Visiting Card'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 5000, 'transaction_date' => '2026-11-18', 'note' => 'Bksh (18.11.26)'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 850, 'transaction_date' => null, 'note' => 'Chatgpt Nov'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 250, 'transaction_date' => null, 'note' => 'Bank Perpose'],
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 820, 'transaction_date' => null, 'note' => 'Dpur Colllege Domain'],
        ];

        $account->transactions()->createMany($rows);
    }

    public function down(): void
    {
        OtherPartyAccount::where('name', 'Smart Soft লিমিটেড')->delete();
    }
};
