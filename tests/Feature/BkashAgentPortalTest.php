<?php

namespace Tests\Feature;

use App\Models\BkashAgentAccount;
use App\Models\BkashAgentLedgerEntry;
use App\Models\BkashDailyReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BkashAgentPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_can_open_accounts_and_view_voucher_based_profit(): void
    {
        $agent = $this->createAgent('report-agent@example.com');
        $date = now()->toDateString();

        $this->actingAs($agent)
            ->post(route('bkash-agent.accounts.store'), [
                'account_name' => 'Main Agent',
                'account_number' => '01700000001',
                'account_type' => 'agent',
            ])
            ->assertRedirect();

        $account = BkashAgentAccount::where('agent_id', $agent->id)->firstOrFail();
        $this->assertSame('agent', $account->account_type);

        $this->post(route('bkash-agent.accounts.store'), [
            'account_name' => 'Personal Wallet',
            'account_number' => '01700000001',
            'account_type' => 'personal',
        ])->assertRedirect();
        $personalAccount = $agent->bkashAccounts()
            ->where('account_name', 'Personal Wallet')
            ->firstOrFail();

        $this->get(route('bkash-agent.opening-balances'))->assertOk();
        $handCash = $agent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();
        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [
                $handCash->id => '10000.00',
                $account->id => '0.00',
                $personalAccount->id => '0.00',
            ],
        ])->assertRedirect(route('bkash-agent.opening-balances'));

        $this->post(route('bkash-agent.parties.store'), [
            'name' => 'Customer One',
            'phone' => '01711111111',
        ])->assertRedirect();
        $this->post(route('bkash-agent.parties.store'), [
            'name' => 'Supplier Two',
        ])->assertRedirect();

        $customer = $agent->bkashParties()->where('name', 'Customer One')->firstOrFail();
        $supplier = $agent->bkashParties()->where('name', 'Supplier Two')->firstOrFail();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'increase',
            'head_id' => $account->id,
            'amount' => '1000.00',
            'description' => 'Wallet funding profit',
        ])->assertRedirect(route('bkash-agent.dashboard', ['date' => $date]));

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'receivable_increase',
            'head_id' => $handCash->id,
            'party_id' => $customer->id,
            'amount' => '100.00',
            'description' => 'Customer due',
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'payable_increase',
            'head_id' => $handCash->id,
            'party_id' => $supplier->id,
            'amount' => '50.00',
            'description' => 'Supplier payable',
        ])->assertRedirect();

        $summary = app(\App\Services\BkashAgentLedgerCalculator::class)->summary($agent, $date);
        $this->assertSame(1000000, $summary['openingCapital']);
        $this->assertSame(1100000, $summary['netAssets']);
        $this->assertSame(100000, $summary['profitToDate']);
        $this->assertSame(100000, $summary['dailyProfit']);

        $this->get(route('bkash-agent.dashboard', ['date' => $date]))
            ->assertOk()
            ->assertSeeText('Main Agent')
            ->assertSeeText('01700000001')
            ->assertSeeText('এজেন্ট')
            ->assertSeeText('Personal Wallet')
            ->assertSeeText('পারসোনাল')
            ->assertSeeText('Customer One')
            ->assertSeeText('Supplier Two')
            ->assertSee('11,000.00')
            ->assertSee('1,000.00');

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'report-superadmin@example.com',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('superadmin.bkash-agents.index'))
            ->assertOk()
            ->assertSeeText('মোট লাভ')
            ->assertSee('1,000.00');
    }

    public function test_opening_balances_can_be_unlocked_for_one_edit_after_vouchers_start(): void
    {
        $agent = $this->createAgent('opening-unlock-agent@example.com');
        $date = now()->toDateString();

        $this->actingAs($agent)->get(route('bkash-agent.opening-balances'))->assertOk();
        $cash = $agent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();
        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [$cash->id => '1000.00'],
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'increase',
            'head_id' => $cash->id,
            'amount' => '100.00',
        ])->assertRedirect();

        $this->get(route('bkash-agent.opening-balances'))
            ->assertOk()
            ->assertSeeText('আনলক করুন');
        $this->from(route('bkash-agent.opening-balances'))
            ->put(route('bkash-agent.opening-balances.update'), [
                'opening_date' => $date,
                'balances' => [$cash->id => '2000.00'],
            ])
            ->assertSessionHasErrors('opening');

        $this->post(route('bkash-agent.opening-balances.unlock'))
            ->assertRedirect(route('bkash-agent.opening-balances'))
            ->assertSessionHas('success');
        $this->assertTrue($agent->bkashOpening()->firstOrFail()->is_unlocked);
        $this->get(route('bkash-agent.opening-balances'))
            ->assertOk()
            ->assertSeeText('সংরক্ষণ করলে আবার লক হবে');

        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [$cash->id => '2000.00'],
        ])->assertRedirect(route('bkash-agent.opening-balances'));
        $opening = $agent->bkashOpening()->firstOrFail();
        $this->assertFalse($opening->is_unlocked);
        $this->assertDatabaseHas('bkash_agent_opening_balances', [
            'opening_id' => $opening->id,
            'account_id' => $cash->id,
            'amount' => '2000.00',
        ]);
        $this->assertDatabaseHas('bkash_agent_vouchers', [
            'agent_id' => $agent->id,
            'amount' => '100.00',
        ]);

        $this->from(route('bkash-agent.opening-balances'))
            ->put(route('bkash-agent.opening-balances.update'), [
                'opening_date' => $date,
                'balances' => [$cash->id => '3000.00'],
            ])
            ->assertSessionHasErrors('opening');
        $this->assertDatabaseHas('bkash_agent_opening_balances', [
            'opening_id' => $opening->id,
            'account_id' => $cash->id,
            'amount' => '2000.00',
        ]);
    }

    public function test_agent_can_create_and_revoke_read_only_api_tokens(): void
    {
        $agent = $this->createAgent('bkash-api-token-agent@example.com');

        $response = $this->actingAs($agent)
            ->post(route('bkash-agent.settings.api-token.create'))
            ->assertRedirect(route('bkash-agent.settings'));
        $token = $response->getSession()->get('generatedApiToken');
        $this->assertNotEmpty($token);
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $agent->id,
            'name' => 'bkash-read-only-api',
            'abilities' => '["bkash:read"]',
        ]);
        $this->get(route('bkash-agent.settings'))
            ->assertOk()
            ->assertSee($token);

        $this->withToken($token)->getJson('/api/v1/bkash-agent/summary')->assertOk();

        $replacementResponse = $this->post(route('bkash-agent.settings.api-token.create'))
            ->assertRedirect(route('bkash-agent.settings'));
        $replacementToken = $replacementResponse->getSession()->get('generatedApiToken');
        $this->assertNotEmpty($replacementToken);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/v1/bkash-agent/summary')->assertUnauthorized();
        $this->app['auth']->forgetGuards();
        $this->withToken($replacementToken)->getJson('/api/v1/bkash-agent/summary')->assertOk();

        $this->actingAs($agent);
        $this->delete(route('bkash-agent.settings.api-token.revoke'))
            ->assertRedirect(route('bkash-agent.settings'));
        $this->app['auth']->forgetGuards();
        $this->withToken($replacementToken)->getJson('/api/v1/bkash-agent/summary')->assertUnauthorized();
    }

    public function test_read_only_api_returns_only_authenticated_agents_bkash_data(): void
    {
        $agent = $this->createAgent('bkash-api-data-agent@example.com');
        $date = now()->toDateString();
        $this->actingAs($agent)->get(route('bkash-agent.opening-balances'))->assertOk();
        $cash = $agent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();

        $this->post(route('bkash-agent.accounts.store'), [
            'account_name' => 'API Wallet',
            'account_number' => '01700000077',
            'account_type' => 'agent',
        ])->assertRedirect();
        $account = $agent->bkashAccounts()->where('account_name', 'API Wallet')->firstOrFail();
        $party = $agent->bkashParties()->create(['name' => 'API Customer']);

        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [
                $cash->id => '1000.00',
                $account->id => '500.00',
            ],
            'party_balances' => [
                $party->id => ['receivable' => '100.00', 'payable' => '25.00'],
            ],
        ])->assertRedirect();
        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'increase',
            'head_id' => $account->id,
            'amount' => '50.00',
            'description' => 'API test transaction',
        ])->assertRedirect();

        $token = $agent->createToken('test-read-only', ['bkash:read'])->plainTextToken;
        $baseUrl = '/api/v1/bkash-agent';
        $this->app['auth']->forgetGuards();
        $this->getJson($baseUrl.'/summary')->assertUnauthorized();

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson($baseUrl.'/summary?date='.$date)
            ->assertOk()
            ->assertJsonPath('data.net_capital', '1625.00')
            ->assertJsonPath('data.profit_to_date', '50.00');
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/user')
            ->assertOk()
            ->assertJsonMissing(['email' => $agent->email]);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson($baseUrl.'/accounts?date='.$date)
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'API Wallet',
                'number' => '01700000077',
                'balance' => '550.00',
            ]);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson($baseUrl.'/parties?date='.$date)
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'API Customer',
                'receivable' => '100.00',
                'payable' => '25.00',
            ]);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson($baseUrl.'/vouchers?from='.$date.'&to='.$date)
            ->assertOk()
            ->assertJsonPath('data.0.description', 'API test transaction');

        $otherAgent = $this->createAgent('bkash-api-other-agent@example.com');
        $otherToken = $otherAgent->createToken('other-read-only', ['bkash:read'])->plainTextToken;
        $this->app['auth']->forgetGuards();
        $this->withToken($otherToken)->getJson($baseUrl.'/accounts')
            ->assertOk()
            ->assertJsonMissing(['number' => '01700000077']);
        $this->withToken($otherToken)->postJson($baseUrl.'/vouchers')
            ->assertStatus(405);
    }

    public function test_party_ledger_tracks_dated_receivables_payables_and_settlements(): void
    {
        $agent = $this->createAgent('ledger-agent@example.com');
        $date = now()->toDateString();

        $this->actingAs($agent)
            ->post(route('bkash-agent.parties.store'), [
                'name' => 'Shared Party',
                'phone' => '01722222222',
            ])
            ->assertRedirect();

        $party = $agent->bkashParties()->where('name', 'Shared Party')->firstOrFail();
        $this->get(route('bkash-agent.opening-balances'))->assertOk();
        $handCash = $agent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();
        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [$handCash->id => '1000.00'],
            'party_balances' => [
                $party->id => ['receivable' => '0.00', 'payable' => '0.00'],
            ],
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'receivable_increase',
            'head_id' => $handCash->id,
            'party_id' => $party->id,
            'amount' => '100.00',
        ])->assertRedirect();
        $voucher = $party->ledgerEntries()->firstOrFail()->voucher;

        $this->put(route('bkash-agent.vouchers.update', $voucher), [
            'entry_date' => $date,
            'transaction_type' => 'receivable_increase',
            'head_id' => $handCash->id,
            'party_id' => $party->id,
            'amount' => '120.00',
        ])->assertRedirect();
        $this->assertSame('120.00', $party->ledgerEntries()->firstOrFail()->amount);

        $this->from(route('bkash-agent.transactions', ['date' => $date]))
            ->post(route('bkash-agent.vouchers.store'), [
                'entry_date' => $date,
                'transaction_type' => 'receivable_decrease',
                'head_id' => $handCash->id,
                'party_id' => $party->id,
                'amount' => '121.00',
            ])
            ->assertSessionHasErrors('amount');

        $this->get(route('bkash-agent.dashboard', ['date' => $date]))
            ->assertOk()
            ->assertSeeText('Shared Party')
            ->assertSee('120.00');

        $this->delete(route('bkash-agent.vouchers.destroy', $voucher))
            ->assertRedirect();
        $this->assertDatabaseMissing('bkash_agent_ledger_entries', ['voucher_id' => $voucher->id]);

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'receivable_increase',
            'party_id' => $party->id,
            'amount' => '100.00',
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'receivable_decrease',
            'head_id' => $handCash->id,
            'party_id' => $party->id,
            'amount' => '40.00',
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'payable_increase',
            'party_id' => $party->id,
            'amount' => '25.00',
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'payable_decrease',
            'head_id' => $handCash->id,
            'party_id' => $party->id,
            'amount' => '5.00',
        ])->assertRedirect();

        $this->from(route('bkash-agent.transactions', ['date' => $date]))
            ->post(route('bkash-agent.vouchers.store'), [
                'entry_date' => $date,
                'transaction_type' => 'receivable_decrease',
                'head_id' => $handCash->id,
                'party_id' => $party->id,
                'amount' => '61.00',
            ])
            ->assertSessionHasErrors('amount');

        $this->get(route('bkash-agent.transactions', ['date' => $date]))
            ->assertOk()
            ->assertSeeText('Shared Party')
            ->assertSee('60.00')
            ->assertSee('20.00');

        $receivableIncrease = $party->ledgerEntries()
            ->where('transaction_type', BkashAgentLedgerEntry::TYPE_RECEIVABLE_INCREASE)
            ->firstOrFail();
        $this->from(route('bkash-agent.transactions', ['date' => $date]))
            ->delete(route('bkash-agent.ledger.destroy', $receivableIncrease))
            ->assertSessionHasErrors('ledger');
        $this->assertDatabaseHas('bkash_agent_ledger_entries', ['id' => $receivableIncrease->id]);

        $otherAgent = $this->createAgent('other-ledger-agent@example.com');
        $this->actingAs($otherAgent)
            ->get(route('bkash-agent.opening-balances'))->assertOk();
        $this->from(route('bkash-agent.transactions'))
            ->post(route('bkash-agent.vouchers.store'), [
                'entry_date' => $date,
                'transaction_type' => 'receivable_increase',
                'party_id' => $party->id,
                'amount' => '1.00',
            ])
            ->assertSessionHasErrors('party_id');
    }

    public function test_party_opening_balances_are_included_in_live_opening_capital(): void
    {
        $agent = $this->createAgent('party-opening-agent@example.com');
        $date = now()->toDateString();
        $party = $agent->bkashParties()->create(['name' => 'Opening Customer']);

        $this->actingAs($agent)->get(route('bkash-agent.opening-balances'))->assertOk();
        $cash = $agent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();
        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [$cash->id => '10000.00'],
            'party_balances' => [
                $party->id => [
                    'receivable' => '3500.00',
                    'payable' => '1200.00',
                ],
            ],
        ])->assertRedirect();

        $summary = app(\App\Services\BkashAgentLedgerCalculator::class)->summary($agent, $date);
        $this->assertSame(1230000, $summary['openingCapital']);
        $this->assertSame(1230000, $summary['netAssets']);
        $this->assertSame(0, $summary['profitToDate']);
        $this->assertSame(350000, $summary['partyBalances']->first()->receivable);
        $this->assertSame(120000, $summary['partyBalances']->first()->payable);

        $this->get(route('bkash-agent.opening-balances'))
            ->assertOk()
            ->assertSee('value="3500.00"', false)
            ->assertSee('value="1200.00"', false)
            ->assertSee('৳12,300.00');

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'receivable_decrease',
            'head_id' => $cash->id,
            'party_id' => $party->id,
            'amount' => '500.00',
        ])->assertRedirect();
        $summary = app(\App\Services\BkashAgentLedgerCalculator::class)->summary($agent, $date);
        $this->assertSame(300000, $summary['partyBalances']->first()->receivable);
        $this->assertSame(1230000, $summary['netAssets']);
    }

    public function test_hand_cash_below_zero_is_counted_as_liability_and_capital_flows_are_not_profit(): void
    {
        $agent = $this->createAgent('negative-cash-agent@example.com');
        $date = now()->toDateString();
        $liability = $agent->bkashAccounts()->create([
            'account_name' => 'Supplier Loan',
            'account_number' => 'HEAD-LOAN',
            'account_type' => 'liability',
        ]);

        $this->actingAs($agent)->get(route('bkash-agent.opening-balances'))->assertOk();
        $cash = $agent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();
        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => $date,
            'balances' => [
                $cash->id => '10000.00',
                $liability->id => '2000.00',
            ],
        ])->assertRedirect();

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'decrease',
            'head_id' => $cash->id,
            'amount' => '12000.00',
        ])->assertRedirect();
        $summary = app(\App\Services\BkashAgentLedgerCalculator::class)->summary($agent, $date);
        $this->assertSame(0, $summary['totalAssets']);
        $this->assertSame(400000, $summary['totalLiabilities']);
        $this->assertSame(-400000, $summary['netAssets']);
        $this->assertSame(-1200000, $summary['profitToDate']);

        $this->post(route('bkash-agent.vouchers.store'), [
            'entry_date' => $date,
            'transaction_type' => 'capital_addition',
            'head_id' => $cash->id,
            'amount' => '500.00',
        ])->assertRedirect();
        $summary = app(\App\Services\BkashAgentLedgerCalculator::class)->summary($agent, $date);
        $this->assertSame(-1200000, $summary['profitToDate']);
    }

    public function test_agent_cannot_edit_or_use_another_agents_account(): void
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

        $this->actingAs($otherAgent)
            ->get(route('bkash-agent.opening-balances'))
            ->assertOk();
        $cash = $otherAgent->bkashAccounts()->where('is_hand_cash', true)->firstOrFail();
        $this->put(route('bkash-agent.opening-balances.update'), [
            'opening_date' => now()->toDateString(),
            'balances' => [$cash->id => '0'],
        ])->assertRedirect();

        $this->from(route('bkash-agent.transactions'))
            ->post(route('bkash-agent.vouchers.store'), [
                'entry_date' => now()->toDateString(),
                'transaction_type' => 'increase',
                'head_id' => $account->id,
                'amount' => '500',
            ])
            ->assertSessionHasErrors('head_id');
    }

    public function test_agent_can_delete_one_legacy_report_without_removing_other_reports(): void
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
        $legacyAccount = $secondReport->accounts()->create([
            'account_name' => 'Legacy wallet',
            'amount' => '500.00',
        ]);

        $this->assertDatabaseHas('bkash_daily_report_dues', [
            'daily_report_id' => $firstReport->id,
            'party_name' => 'Legacy Customer',
            'amount' => '100.00',
        ]);
        $this->assertDatabaseHas('bkash_daily_report_dues', [
            'daily_report_id' => $secondReport->id,
            'party_name' => 'Legacy Customer',
            'amount' => '80.00',
        ]);

        $this->actingAs($agent)
            ->delete(route('bkash-agent.legacy-reports.destroy', $secondReport))
            ->assertRedirect(route('bkash-agent.dashboard'));

        $this->assertDatabaseHas('bkash_daily_reports', ['id' => $firstReport->id]);
        $this->assertDatabaseMissing('bkash_daily_reports', ['id' => $secondReport->id]);
        $this->assertDatabaseMissing('bkash_daily_report_dues', ['daily_report_id' => $secondReport->id]);
        $this->assertDatabaseMissing('bkash_daily_report_accounts', ['id' => $legacyAccount->id]);

        $otherAgent = $this->createAgent('legacy-report-owner@example.com');
        $otherReport = BkashDailyReport::create([
            'agent_id' => $otherAgent->id,
            'report_date' => '2026-12-10',
            'hand_cash' => '0.00',
        ]);

        $this->delete(route('bkash-agent.legacy-reports.destroy', $otherReport))->assertNotFound();
        $this->assertDatabaseHas('bkash_daily_reports', ['id' => $otherReport->id]);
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

        $this->get(route('bkash-agent.dashboard'))
            ->assertOk()
            ->assertSeeText('Smart Agent House');

        $this->get(route('bkash-agent.settings'))
            ->assertOk()
            ->assertSee('value="01700000009"', false)
            ->assertSee('value="office@example.com"', false)
            ->assertSee('Dhaka');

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
