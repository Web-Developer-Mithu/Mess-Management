<?php

namespace Tests\Feature;

use App\Models\OtherPartyAccount;
use App\Models\OtherPartyTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OtherPartyTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_see_menu_and_open_other_transactions_page(): void
    {
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();

        $this->actingAs($superAdmin)
            ->get(route('superadmin.dashboard'))
            ->assertOk()
            ->assertSee("Mithu's Transaction With Others", false);

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.index'))
            ->assertOk()
            ->assertDontSee('absolute right-0 z-10', false);
    }

    public function test_super_admin_can_create_and_update_organization_account_with_logo(): void
    {
        Storage::fake('public');
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.create'))
            ->assertOk()
            ->assertSeeText('Account Category')
            ->assertSeeText('Regular');

        $response = $this->actingAs($superAdmin)
            ->post(route('superadmin.other-transactions.store'), [
                'type' => OtherPartyAccount::TYPE_ORGANIZATION,
                'name' => 'ABC Enterprise',
                'address' => 'Dhaka, Bangladesh',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ]);

        $account = OtherPartyAccount::where('name', 'ABC Enterprise')->firstOrFail();
        $response->assertRedirect(route('superadmin.other-transactions.show', $account));
        $this->assertSame(OtherPartyAccount::CATEGORY_REGULAR, $account->category);
        $this->assertNotNull($account->logo_path);
        Storage::disk('public')->assertExists($account->logo_path);

        $oldLogo = $account->logo_path;

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.edit', $account))
            ->assertOk()
            ->assertSeeText('Account Category')
            ->assertSeeText('Regular');

        $this->actingAs($superAdmin)
            ->put(route('superadmin.other-transactions.update', $account), [
                'type' => OtherPartyAccount::TYPE_ORGANIZATION,
                'category' => OtherPartyAccount::CATEGORY_DELAYED,
                'name' => 'ABC Enterprise Ltd',
                'address' => 'Mirpur, Dhaka',
                'logo' => UploadedFile::fake()->image('new-logo.png'),
            ])
            ->assertRedirect(route('superadmin.other-transactions.show', $account));

        $account->refresh();
        $this->assertSame('ABC Enterprise Ltd', $account->name);
        $this->assertSame(OtherPartyAccount::CATEGORY_DELAYED, $account->category);
        $this->assertSame('Mirpur, Dhaka', $account->address);
        Storage::disk('public')->assertMissing($oldLogo);
        Storage::disk('public')->assertExists($account->logo_path);
    }

    public function test_super_admin_can_record_expense_and_receive_transactions(): void
    {
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();
        $account = OtherPartyAccount::create([
            'type' => OtherPartyAccount::TYPE_PERSON,
            'name' => 'Karim',
            'address' => 'Uttara',
        ]);

        $this->actingAs($superAdmin)
            ->post(route('superadmin.other-transactions.transactions.store', $account), [
                'type' => OtherPartyTransaction::TYPE_EXPENSE,
                'amount' => 1500,
                'transaction_date' => '2026-12-03',
                'note' => 'Office supply',
            ])
            ->assertRedirect(route('superadmin.other-transactions.show', $account));

        $this->actingAs($superAdmin)
            ->post(route('superadmin.other-transactions.transactions.store', $account), [
                'type' => OtherPartyTransaction::TYPE_RECEIVE,
                'amount' => 2500,
                'transaction_date' => '2026-12-03',
                'note' => 'Payment received',
            ])
            ->assertRedirect(route('superadmin.other-transactions.show', $account));

        $this->assertSame(2, $account->transactions()->count());

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.show', $account))
            ->assertOk()
            ->assertSeeText('Payment')
            ->assertSee('1,500.00')
            ->assertSee('2,500.00')
            ->assertSee('1,000.00');
    }

    public function test_account_category_filter_shows_closed_balances_and_category_totals(): void
    {
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();
        $regular = $this->createAccount('Regular Customer', OtherPartyAccount::CATEGORY_REGULAR);
        $delayed = $this->createAccount('Delayed Customer', OtherPartyAccount::CATEGORY_DELAYED);
        $uncertain = $this->createAccount('Uncertain Customer', OtherPartyAccount::CATEGORY_UNCERTAIN);
        $closed = $this->createAccount('Settled Customer', OtherPartyAccount::CATEGORY_DELAYED);

        $regular->transactions()->createMany([
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => '100.00'],
            ['type' => OtherPartyTransaction::TYPE_RECEIVE, 'amount' => '40.00'],
        ]);
        $delayed->transactions()->createMany([
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => '200.00'],
            ['type' => OtherPartyTransaction::TYPE_RECEIVE, 'amount' => '100.00'],
        ]);
        $uncertain->transactions()->create([
            'type' => OtherPartyTransaction::TYPE_EXPENSE,
            'amount' => '300.00',
        ]);
        $closed->transactions()->createMany([
            ['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => '50.00'],
            ['type' => OtherPartyTransaction::TYPE_RECEIVE, 'amount' => '50.00'],
        ]);
        $accountsWithTotals = OtherPartyAccount::query()
            ->withSum(['transactions as total_expense' => fn ($query) => $query->where('type', OtherPartyTransaction::TYPE_EXPENSE)], 'amount')
            ->withSum(['transactions as total_receive' => fn ($query) => $query->where('type', OtherPartyTransaction::TYPE_RECEIVE)], 'amount')
            ->get();
        $expectedRegularPayment = $accountsWithTotals
            ->filter(function (OtherPartyAccount $account) {
                $balance = round((float) ($account->total_receive ?? 0) - (float) ($account->total_expense ?? 0), 2);

                return $account->effectiveCategory($balance) === OtherPartyAccount::CATEGORY_REGULAR;
            })
            ->sum('total_expense');
        $expectedRegularAndDelayedPayment = $accountsWithTotals
            ->filter(function (OtherPartyAccount $account) {
                $balance = round((float) ($account->total_receive ?? 0) - (float) ($account->total_expense ?? 0), 2);

                return in_array($account->effectiveCategory($balance), [
                    OtherPartyAccount::CATEGORY_REGULAR,
                    OtherPartyAccount::CATEGORY_DELAYED,
                ], true);
            })
            ->sum('total_expense');
        $expectedAllPayment = OtherPartyTransaction::where('type', OtherPartyTransaction::TYPE_EXPENSE)->sum('amount');

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.index'))
            ->assertOk()
            ->assertSee('Regular Customer')
            ->assertDontSee('Delayed Customer')
            ->assertDontSee('Settled Customer')
            ->assertSee('Total Payment')
            ->assertSee('৳ '.number_format($expectedRegularPayment, 2));

        $this->get(route('superadmin.other-transactions.index', ['category' => 'all']))
            ->assertOk()
            ->assertSee('Regular Customer')
            ->assertSee('Delayed Customer')
            ->assertSee('Uncertain Customer')
            ->assertSee('Settled Customer')
            ->assertSee('৳ '.number_format($expectedAllPayment, 2));

        $this->get(route('superadmin.other-transactions.index', ['category' => 'closed']))
            ->assertOk()
            ->assertSee('Settled Customer')
            ->assertSee('Closed')
            ->assertDontSee('Delayed Customer');

        $this->get(route('superadmin.other-transactions.index', ['category' => 'delayed']))
            ->assertOk()
            ->assertSee('Delayed Customer')
            ->assertSee('Delayed')
            ->assertDontSee('Settled Customer')
            ->assertSee('৳ 200.00');

        $this->get(route('superadmin.other-transactions.index', [
            'categories' => ['regular', 'delayed'],
        ]))
            ->assertOk()
            ->assertSee('Regular Customer')
            ->assertSee('Delayed Customer')
            ->assertDontSee('Uncertain Customer')
            ->assertDontSee('Settled Customer')
            ->assertSee('৳ '.number_format($expectedRegularAndDelayedPayment, 2));
    }

    public function test_account_search_filters_by_name_or_address_within_selected_category(): void
    {
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();
        $matching = $this->createAccount('Searchable Customer', OtherPartyAccount::CATEGORY_REGULAR);
        $matching->update(['address' => 'North Search Road']);
        $matching->transactions()->create(['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 100]);
        $another = $this->createAccount('Another Customer', OtherPartyAccount::CATEGORY_REGULAR);
        $another->transactions()->create(['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 100]);
        $delayed = $this->createAccount('Delayed Search Customer', OtherPartyAccount::CATEGORY_DELAYED);
        $delayed->transactions()->create(['type' => OtherPartyTransaction::TYPE_EXPENSE, 'amount' => 100]);

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.index', [
                'category' => 'regular',
                'search' => 'Search',
            ]))
            ->assertOk()
            ->assertSee('Searchable Customer')
            ->assertDontSee('Another Customer')
            ->assertDontSee('Delayed Search Customer')
            ->assertSee('value="Search"', false)
            ->assertSee('value="regular"', false);

        $this->get(route('superadmin.other-transactions.index', [
            'category' => 'all',
            'search' => 'North Search Road',
        ]))
            ->assertOk()
            ->assertSee('Searchable Customer')
            ->assertDontSee('Another Customer');
    }

    public function test_account_can_be_pinned_and_appears_before_newer_unpinned_accounts(): void
    {
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();
        $pinned = $this->createAccount('Older Pinned Account', OtherPartyAccount::CATEGORY_REGULAR);
        $unpinned = $this->createAccount('Newer Unpinned Account', OtherPartyAccount::CATEGORY_REGULAR);

        $this->actingAs($superAdmin)
            ->post(route('superadmin.other-transactions.pin', $pinned), [
                'categories' => ['all'],
                'search' => '',
            ])
            ->assertRedirect(route('superadmin.other-transactions.index', ['categories' => ['all']]));

        $this->assertTrue($pinned->fresh()->is_pinned);

        $this->get(route('superadmin.other-transactions.index', ['category' => 'all']))
            ->assertOk()
            ->assertSeeInOrder(['Older Pinned Account', 'Newer Unpinned Account'])
            ->assertSeeText('Pinned')
            ->assertSeeText('Unpin');

        $this->post(route('superadmin.other-transactions.pin', $pinned), [
            'categories' => ['all'],
            'search' => '',
        ])->assertRedirect(route('superadmin.other-transactions.index', ['categories' => ['all']]));

        $this->assertFalse($pinned->fresh()->is_pinned);
    }

    private function createAccount(string $name, string $category): OtherPartyAccount
    {
        return OtherPartyAccount::create([
            'type' => OtherPartyAccount::TYPE_PERSON,
            'category' => $category,
            'name' => $name,
        ]);
    }
}
