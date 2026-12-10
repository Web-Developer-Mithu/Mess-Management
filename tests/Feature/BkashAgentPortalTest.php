<?php

namespace Tests\Feature;

use App\Models\BkashAgentAccount;
use App\Models\BkashAgentLedgerEntry;
use App\Models\BkashAgentParty;
use App\Models\BkashDailyReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BkashAgentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_create_typed_accounts_and_view_daily_profit_report(): void
    {
        $agent = $this->createAgent('report-agent@example.com');

        $this->actingAs($agent)
            ->post(route('bkash-agent.accounts.store'), [
                'account_name' => 'Main Agent',
                'account_number' => '01700000001',
                'account_type' => 'agent',
            ])
            ->assertRedirect();

        $account = BkashAgentAccount::where('agent_id', $agent->id)->firstOrFail();
        $this->assertSame('agent', $account->account_type);

        $personalAccount = $agent->bkashAccounts()->create([
            'account_name' => 'Personal Wallet',
            'account_number' => '01700000003',
            'account_type' => 'personal',
        ]);

        $this->post(route('bkash-agent.parties.store'), [
            'name' => 'Customer One',
            'phone' => '01711111111',
        ])->assertRedirect();
        $this->post(route('bkash-agent.parties.store'), [
            'name' => 'Supplier Two',
        ])->assertRedirect();

        $customer = $agent->bkashParties()->where('name', 'Customer One')->firstOrFail();
        $supplier = $agent->bkashParties()->where('name', 'Supplier Two')->firstOrFail();

        $this->post(route('bkash-agent.ledger.store'), [
            'party_id' => $customer->id,
            'entry_date' => '2026-12-09',
            'transaction_type' => 'receivable_increase',
            'amount' => '100.00',
            'description' => 'Customer due',
        ])->assertRedirect();

        $this->post(route('bkash-agent.ledger.store'), [
            'party_id' => $supplier->id,
            'entry_date' => '2026-12-10',
            'transaction_type' => 'payable_increase',
            'amount' => '50.00',
            'description' => 'Supplier payable',
        ])->assertRedirect();

        $this->post(route('bkash-agent.reports.store'), [
            'report_date' => '2026-12-09',
            'hand_cash' => '100.00',
            'hand_cash_capital_added' => '0',
            'hand_cash_capital_withdrawn' => '0',
            'account_capital_added' => [
                $account->id => '1000.00',
                $personalAccount->id => '0.00',
            ],
            'account_capital_withdrawn' => [
                $account->id => '0',
                $personalAccount->id => '0',
            ],
            'account_balances' => [
                $account->id => '1200.00',
                $personalAccount->id => '0.00',
            ],
        ])->assertRedirect(route('bkash-agent.dashboard', ['date' => '2026-12-09']));

        $this->post(route('bkash-agent.reports.store'), [
            'report_date' => '2026-12-10',
            'hand_cash' => '90.00',
            'hand_cash_capital_added' => '0',
            'hand_cash_capital_withdrawn' => '10.00',
            'account_capital_added' => [
                $account->id => '100.00',
                $personalAccount->id => '500.00',
            ],
            'account_capital_withdrawn' => [
                $account->id => '20.00',
                $personalAccount->id => '0',
            ],
            'account_balances' => [
                $account->id => '1290.00',
                $personalAccount->id => '550.00',
            ],
        ])->assertRedirect(route('bkash-agent.dashboard', ['date' => '2026-12-10']));

        $this->get(route('bkash-agent.dashboard', ['date' => '2026-12-10']))
            ->assertOk()
            ->assertSeeText('Main Agent')
            ->assertSeeText('01700000001')
            ->assertSeeText('এজেন্ট')
            ->assertSeeText('Personal Wallet')
            ->assertSeeText('পারসোনাল')
            ->assertSeeText('Customer One')
            ->assertSeeText('Supplier Two')
            ->assertSee('1,570.00')
            ->assertSee('410.00')
            ->assertSee('1,980.00')
            ->assertSee('10.00');

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'report-superadmin@example.com',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('superadmin.bkash-agents.index'))
            ->assertOk()
            ->assertSeeText('দিনের লাভ/ক্ষতি')
            ->assertSee('10.00');
    }

    public function test_party_ledger_tracks_dated_receivables_payables_and_settlements(): void
    {
        $agent = $this->createAgent('ledger-agent@example.com');

        $this->actingAs($agent)
            ->post(route('bkash-agent.parties.store'), [
                'name' => 'Shared Party',
                'phone' => '01722222222',
            ])
            ->assertRedirect();

        $party = $agent->bkashParties()->where('name', 'Shared Party')->firstOrFail();
        foreach ([
            ['2026-12-08', 'receivable_increase', '100.00'],
            ['2026-12-09', 'receivable_decrease', '40.00'],
            ['2026-12-09', 'payable_increase', '25.00'],
            ['2026-12-10', 'payable_decrease', '5.00'],
        ] as [$date, $type, $amount]) {
            $this->post(route('bkash-agent.ledger.store'), [
                'party_id' => $party->id,
                'entry_date' => $date,
                'transaction_type' => $type,
                'amount' => $amount,
            ])->assertRedirect(route('bkash-agent.dashboard', ['date' => $date]));
        }

        $this->from(route('bkash-agent.dashboard', ['date' => '2026-12-09']))
            ->post(route('bkash-agent.ledger.store'), [
                'party_id' => $party->id,
                'entry_date' => '2026-12-09',
                'transaction_type' => 'receivable_decrease',
                'amount' => '61.00',
            ])
            ->assertSessionHasErrors('amount');

        $this->get(route('bkash-agent.dashboard', ['date' => '2026-12-09']))
            ->assertOk()
            ->assertSeeText('Shared Party')
            ->assertSeeText('পাওনা আদায়')
            ->assertSee('60.00')
            ->assertSee('25.00');

        $this->get(route('bkash-agent.dashboard', ['date' => '2026-12-10']))
            ->assertOk()
            ->assertSee('60.00')
            ->assertSee('20.00');

        $receivableIncrease = $party->ledgerEntries()
            ->where('transaction_type', BkashAgentLedgerEntry::TYPE_RECEIVABLE_INCREASE)
            ->firstOrFail();
        $this->from(route('bkash-agent.dashboard', ['date' => '2026-12-10']))
            ->delete(route('bkash-agent.ledger.destroy', $receivableIncrease))
            ->assertSessionHasErrors('ledger');
        $this->assertDatabaseHas('bkash_agent_ledger_entries', ['id' => $receivableIncrease->id]);

        $otherAgent = $this->createAgent('other-ledger-agent@example.com');
        $this->actingAs($otherAgent)
            ->from(route('bkash-agent.dashboard'))
            ->post(route('bkash-agent.ledger.store'), [
                'party_id' => $party->id,
                'entry_date' => '2026-12-10',
                'transaction_type' => 'receivable_increase',
                'amount' => '1.00',
            ])
            ->assertSessionHasErrors('party_id');
    }

    public function test_agent_cannot_edit_or_report_another_agents_account(): void
    {
        $owner = $this->createAgent('account-owner@example.com');
        $otherAgent = $this->createAgent('other-agent@example.com');
        $account = $owner->bkashAccounts()->create([
            'account_name' => 'Private Agent Account',
            'account_number' => '01700000002',
            'account_type' => 'personal',
        ]);

        $this->actingAs($otherAgent)
            ->put(route('bkash-agent.accounts.update', $account), [
                'account_name' => 'Changed',
                'account_number' => '01700000002',
                'account_type' => 'personal',
            ])
            ->assertNotFound();

        $this->from(route('bkash-agent.dashboard'))
            ->post(route('bkash-agent.reports.store'), [
                'report_date' => '2026-12-10',
                'hand_cash' => '0',
                'hand_cash_capital_added' => '0',
                'hand_cash_capital_withdrawn' => '0',
                'account_balances' => [$account->id => '500'],
            ])
            ->assertSessionHasErrors('account_balances');
    }

    public function test_party_ledger_migration_preserves_existing_daily_due_balances(): void
    {
        $agent = $this->createAgent('legacy-ledger-agent@example.com');
        $firstReport = BkashDailyReport::create([
            'agent_id' => $agent->id,
            'report_date' => '2026-12-08',
            'hand_cash' => '0.00',
        ]);
        $firstReport->dues()->create([
            'party_name' => 'Legacy Customer',
            'direction' => 'receivable',
            'amount' => '100.00',
        ]);

        $secondReport = BkashDailyReport::create([
            'agent_id' => $agent->id,
            'report_date' => '2026-12-09',
            'hand_cash' => '0.00',
        ]);
        $secondReport->dues()->create([
            'party_name' => 'Legacy Customer',
            'direction' => 'receivable',
            'amount' => '80.00',
        ]);
        $secondReport->dues()->create([
            'party_name' => 'Legacy Supplier',
            'direction' => 'payable',
            'amount' => '20.00',
        ]);

        $migration = require database_path('migrations/2026_12_10_151000_create_bkash_agent_party_ledger.php');
        $migration->down();
        $migration->up();

        $firstDayBalances = BkashAgentParty::balancesForAgentAsOf($agent->id, '2026-12-08')
            ->keyBy(fn ($balance) => $balance->party->name);
        $balances = BkashAgentParty::balancesForAgentAsOf($agent->id, '2026-12-09')
            ->keyBy(fn ($balance) => $balance->party->name);

        $this->assertSame(10000, $firstDayBalances['Legacy Customer']->receivable);
        $this->assertSame(8000, $balances['Legacy Customer']->receivable);
        $this->assertSame(2000, $balances['Legacy Supplier']->payable);
        $this->assertSame(10000, $firstReport->netAssetsInMinorUnits());
        $this->assertSame(6000, $secondReport->netAssetsInMinorUnits());
    }

    public function test_agent_can_update_organization_profile_without_changing_another_agents_settings(): void
    {
        $agent = $this->createAgent('profile-agent@example.com');

        $this->actingAs($agent)
            ->get(route('bkash-agent.settings'))
            ->assertOk()
            ->assertSeeText($agent->name);

        $this->put(route('bkash-agent.settings.update'), [
            'organization_name' => 'Smart Agent House',
            'phone' => '01700000009',
            'email' => 'office@example.com',
            'address' => 'Dhaka',
        ])->assertRedirect(route('bkash-agent.settings'));

        $this->assertDatabaseHas('bkash_agent_settings', [
            'agent_id' => $agent->id,
            'organization_name' => 'Smart Agent House',
            'phone' => '01700000009',
            'email' => 'office@example.com',
            'address' => 'Dhaka',
        ]);

        $this->post(route('bkash-agent.reports.store'), [
            'report_date' => now()->toDateString(),
            'hand_cash' => 1000,
            'hand_cash_capital_added' => 1000,
            'hand_cash_capital_withdrawn' => 0,
        ])->assertRedirect();

        $this->get(route('bkash-agent.dashboard'))
            ->assertOk()
            ->assertSeeText('Smart Agent House')
            ->assertSeeText('01700000009')
            ->assertSeeText('office@example.com')
            ->assertSeeText('Dhaka');

        $otherAgent = $this->createAgent('separate-profile@example.com');
        $this->actingAs($otherAgent)
            ->get(route('bkash-agent.settings'))
            ->assertOk()
            ->assertSeeText($otherAgent->name)
            ->assertDontSeeText('Smart Agent House');
    }

    private function createAgent(string $email): User
    {
        return User::create([
            'name' => 'Test Agent',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => User::ROLE_BKASH_AGENT,
        ]);
    }
}
