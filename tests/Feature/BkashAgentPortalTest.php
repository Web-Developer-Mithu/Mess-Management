<?php

namespace Tests\Feature;

use App\Models\BkashAgentAccount;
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
            'dues' => [
                ['party_name' => 'Customer One', 'direction' => 'receivable', 'amount' => '100.00'],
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
            'dues' => [
                ['party_name' => 'Customer One', 'direction' => 'receivable', 'amount' => '100.00'],
                ['party_name' => 'Supplier Two', 'direction' => 'payable', 'amount' => '50.00'],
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
