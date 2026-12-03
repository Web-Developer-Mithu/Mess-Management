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
            ->assertOk();
    }

    public function test_super_admin_can_create_and_update_organization_account_with_logo(): void
    {
        Storage::fake('public');
        $superAdmin = User::where('email', 'mdmithurahman40@gmail.com')->firstOrFail();

        $response = $this->actingAs($superAdmin)
            ->post(route('superadmin.other-transactions.store'), [
                'type' => OtherPartyAccount::TYPE_ORGANIZATION,
                'name' => 'ABC Enterprise',
                'address' => 'Dhaka, Bangladesh',
                'logo' => UploadedFile::fake()->image('logo.png'),
            ]);

        $account = OtherPartyAccount::where('name', 'ABC Enterprise')->firstOrFail();
        $response->assertRedirect(route('superadmin.other-transactions.show', $account));
        $this->assertNotNull($account->logo_path);
        Storage::disk('public')->assertExists($account->logo_path);

        $oldLogo = $account->logo_path;

        $this->actingAs($superAdmin)
            ->put(route('superadmin.other-transactions.update', $account), [
                'type' => OtherPartyAccount::TYPE_ORGANIZATION,
                'name' => 'ABC Enterprise Ltd',
                'address' => 'Mirpur, Dhaka',
                'logo' => UploadedFile::fake()->image('new-logo.png'),
            ])
            ->assertRedirect(route('superadmin.other-transactions.show', $account));

        $account->refresh();
        $this->assertSame('ABC Enterprise Ltd', $account->name);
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

        $this->assertDatabaseCount('other_party_transactions', 2);

        $this->actingAs($superAdmin)
            ->get(route('superadmin.other-transactions.show', $account))
            ->assertOk()
            ->assertSee('1,500.00')
            ->assertSee('2,500.00')
            ->assertSee('1,000.00');
    }
}

