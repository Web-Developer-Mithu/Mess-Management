<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BazarListController;
use App\Http\Controllers\DailyMealController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\MealDecisionController;
use App\Http\Controllers\MealScheduleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Controllers\MessDashboardController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WeeklyMenuController;

Route::get('/manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.webmanifest');
Route::get('/manifest.json', [PwaController::class, 'manifest'])->name('pwa.manifest');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [MessDashboardController::class, 'index'])->name('dashboard');

Route::middleware(['auth', 'mess.active'])->group(function () {
    Route::get('/mess/settings', [MessDashboardController::class, 'settings'])->name('mess.settings');
    Route::put('/mess/settings', [MessDashboardController::class, 'updateSettings'])->name('mess.settings.update');
    Route::post('/mess/animation-schedule', [MessDashboardController::class, 'updateAnimationSchedule'])->name('mess.animation.schedule');
    Route::get('/menus/weekly', [WeeklyMenuController::class, 'edit'])->name('menus.weekly');
    Route::put('/menus/weekly', [WeeklyMenuController::class, 'update'])->name('menus.weekly.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/expenses', [ReportController::class, 'expenses'])->name('reports.expenses');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::post('/members/bulk-update', [MemberController::class, 'bulkUpdate'])->name('members.bulk.update');
    Route::post('/members/roles', [MemberController::class, 'storeCustomRole'])->name('members.roles.store');
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::post('/members/{member}/credentials', [MemberController::class, 'updateCredentials'])->name('members.credentials.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::post('/members/{member}/restore', [MemberController::class, 'restore'])->name('members.restore');
    Route::get('/members/trash', [MemberController::class, 'trash'])->name('members.trash');

    Route::get('/meals/create', [MealController::class, 'create'])->name('meals.create');
    Route::post('/meals', [MealController::class, 'store'])->name('meals.store');
    Route::get('/meals/bulk/create', [MealController::class, 'createBulk'])->name('meals.bulk.create');
    Route::post('/meals/bulk', [MealController::class, 'storeBulk'])->name('meals.bulk.store');

    Route::get('/meals/schedules', [MealScheduleController::class, 'index'])->name('meals.schedules.index');
    Route::post('/meals/schedules', [MealScheduleController::class, 'store'])->name('meals.schedules.store');
    Route::put('/meals/schedules/{mealSchedule}', [MealScheduleController::class, 'update'])->name('meals.schedules.update');
    Route::delete('/meals/schedules/{mealSchedule}', [MealScheduleController::class, 'destroy'])->name('meals.schedules.destroy');
    Route::post('/meals/schedules/policy', [MealScheduleController::class, 'updatePolicy'])->name('meals.schedules.policy');
    Route::get('/meals/daily-board', [DailyMealController::class, 'index'])->name('meals.daily.board');
    Route::post('/meals/daily-board/toggle', [DailyMealController::class, 'toggleSlot'])->name('meals.daily.toggle');

    Route::get('/my-meals', [MemberPortalController::class, 'myMeals'])->name('member.my_meals');
    Route::post('/my-meals/toggle', [MemberPortalController::class, 'toggleMySlot'])->name('member.my_meals.toggle');

    Route::get('/meal-schedules', [MealScheduleController::class, 'index'])->name('meal_schedules.index');
    Route::post('/meal-schedules', [MealScheduleController::class, 'store'])->name('meal_schedules.store');
    Route::post('/meal-schedules/{mealSchedule}/decision', [MealDecisionController::class, 'store'])->name('meal_schedules.decision.store');

    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::post('/expenses/{expense}/restore', [ExpenseController::class, 'restore'])->name('expenses.restore');

    Route::get('/members/{member}/statement', [MemberController::class, 'statement'])->name('members.statement');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    Route::get('/payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');

    Route::get('/bazar', [BazarListController::class, 'index'])->name('bazar.index');
    Route::post('/bazar', [BazarListController::class, 'store'])->name('bazar.store');
    Route::put('/bazar/{bazarList}', [BazarListController::class, 'update'])->name('bazar.update');
    Route::post('/bazar/{bazarList}/toggle', [BazarListController::class, 'toggleStatus'])->name('bazar.toggle');
    Route::post('/bazar/{bazarList}/convert-to-expense', [BazarListController::class, 'convertToExpense'])->name('bazar.convert');
    Route::delete('/bazar/{bazarList}', [BazarListController::class, 'destroy'])->name('bazar.destroy');

    Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
    Route::post('/notices', [NoticeController::class, 'store'])->name('notices.store');
    Route::put('/notices/{notice}', [NoticeController::class, 'update'])->name('notices.update');
    Route::post('/notices/{notice}/toggle', [NoticeController::class, 'toggleActive'])->name('notices.toggle');
    Route::delete('/notices/{notice}', [NoticeController::class, 'destroy'])->name('notices.destroy');

    Route::post('/mess/close-month', [MessDashboardController::class, 'closeMonth'])->name('mess.close.month');
    Route::post('/mess/reopen-month', [MessDashboardController::class, 'reopenMonth'])->name('mess.reopen.month');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::put('/inventory/{inventoryItem}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::post('/inventory/{inventoryItem}/adjust', [InventoryController::class, 'adjustStock'])->name('inventory.adjust');
    Route::post('/inventory/{inventoryItem}/send-to-bazar', [InventoryController::class, 'sendToBazar'])->name('inventory.send_to_bazar');
    Route::delete('/inventory/{inventoryItem}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    Route::get('/account/password/edit', [PasswordController::class, 'editOwn'])->name('account.password.edit');
    Route::put('/account/password', [PasswordController::class, 'updateOwn'])->name('account.password.update');

});

Route::middleware('auth')->group(function () {
    Route::post('/stop-impersonating', [\App\Http\Controllers\SuperAdminController::class, 'stopImpersonating'])->name('stop.impersonating');
});

Route::get('/shared-report/{token}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'viewSharedReport'])->name('other-transactions.shared');
Route::get('/w/{slug}', [\App\Http\Controllers\WriterPortalController::class, 'publicSite'])->name('writer.public');

Route::middleware(['auth', 'writer'])->group(function () {
    Route::get('/writer', [\App\Http\Controllers\WriterPortalController::class, 'dashboard'])->name('writer.dashboard');
    Route::post('/writer/leave-impersonation', [\App\Http\Controllers\WriterPortalController::class, 'leaveImpersonation'])->name('writer.impersonate.leave');
    Route::put('/writer/profile', [\App\Http\Controllers\WriterPortalController::class, 'updateProfile'])->name('writer.profile.update');
    Route::put('/writer/password', [\App\Http\Controllers\WriterPortalController::class, 'updateOwnPassword'])->name('writer.password.update');
    Route::post('/writer/posts', [\App\Http\Controllers\WriterPortalController::class, 'storePost'])->name('writer.posts.store');
    Route::put('/writer/posts/{post}', [\App\Http\Controllers\WriterPortalController::class, 'updatePost'])->name('writer.posts.update');
    Route::delete('/writer/posts/{post}', [\App\Http\Controllers\WriterPortalController::class, 'destroyPost'])->name('writer.posts.destroy');
});

Route::middleware(['auth', 'bkash.agent'])->group(function () {
    Route::get('/bkash-agent', [\App\Http\Controllers\BkashAgentController::class, 'dashboard'])->name('bkash-agent.dashboard');
    Route::delete('/bkash-agent/legacy-reports/{report}', [\App\Http\Controllers\BkashAgentController::class, 'destroyLegacyReport'])->name('bkash-agent.legacy-reports.destroy');
    Route::get('/bkash-agent/transactions', [\App\Http\Controllers\BkashAgentController::class, 'transactions'])->name('bkash-agent.transactions');
    Route::get('/bkash-agent/opening-balances', [\App\Http\Controllers\BkashAgentController::class, 'openingBalances'])->name('bkash-agent.opening-balances');
    Route::post('/bkash-agent/opening-balances/unlock', [\App\Http\Controllers\BkashAgentController::class, 'unlockOpeningBalances'])->name('bkash-agent.opening-balances.unlock');
    Route::put('/bkash-agent/opening-balances', [\App\Http\Controllers\BkashAgentController::class, 'updateOpeningBalances'])->name('bkash-agent.opening-balances.update');
    Route::get('/bkash-agent/settings', [\App\Http\Controllers\BkashAgentController::class, 'settings'])->name('bkash-agent.settings');
    Route::put('/bkash-agent/settings', [\App\Http\Controllers\BkashAgentController::class, 'updateSettings'])->name('bkash-agent.settings.update');
    Route::post('/bkash-agent/settings/api-token', [\App\Http\Controllers\BkashAgentController::class, 'createApiToken'])->name('bkash-agent.settings.api-token.create');
    Route::delete('/bkash-agent/settings/api-token', [\App\Http\Controllers\BkashAgentController::class, 'revokeApiToken'])->name('bkash-agent.settings.api-token.revoke');
    Route::post('/bkash-agent/parties', [\App\Http\Controllers\BkashAgentController::class, 'storeParty'])->name('bkash-agent.parties.store');
    Route::put('/bkash-agent/parties/{party}', [\App\Http\Controllers\BkashAgentController::class, 'updateParty'])->name('bkash-agent.parties.update');
    Route::delete('/bkash-agent/parties/{party}', [\App\Http\Controllers\BkashAgentController::class, 'destroyParty'])->name('bkash-agent.parties.destroy');
    Route::delete('/bkash-agent/ledger/{entry}', [\App\Http\Controllers\BkashAgentController::class, 'destroyLedgerEntry'])->name('bkash-agent.ledger.destroy');
    Route::post('/bkash-agent/vouchers', [\App\Http\Controllers\BkashAgentController::class, 'storeVoucher'])->name('bkash-agent.vouchers.store');
    Route::put('/bkash-agent/vouchers/{voucher}', [\App\Http\Controllers\BkashAgentController::class, 'updateVoucher'])->name('bkash-agent.vouchers.update');
    Route::delete('/bkash-agent/vouchers/{voucher}', [\App\Http\Controllers\BkashAgentController::class, 'destroyVoucher'])->name('bkash-agent.vouchers.destroy');
    Route::post('/bkash-agent/accounts', [\App\Http\Controllers\BkashAgentController::class, 'storeAccount'])->name('bkash-agent.accounts.store');
    Route::put('/bkash-agent/accounts/{account}', [\App\Http\Controllers\BkashAgentController::class, 'updateAccount'])->name('bkash-agent.accounts.update');
    Route::delete('/bkash-agent/accounts/{account}', [\App\Http\Controllers\BkashAgentController::class, 'destroyAccount'])->name('bkash-agent.accounts.destroy');
    Route::put('/bkash-agent/password', [\App\Http\Controllers\BkashAgentController::class, 'updateOwnPassword'])->name('bkash-agent.password.update');
    Route::post('/bkash-agent/leave-impersonation', [\App\Http\Controllers\BkashAgentController::class, 'leaveImpersonation'])->name('bkash-agent.impersonate.leave');
});

Route::middleware(['auth', 'superadmin'])->group(function () {
    Route::get('/superadmin', [\App\Http\Controllers\SuperAdminController::class, 'index'])->name('superadmin.dashboard');
    Route::get('/superadmin/site-settings', [\App\Http\Controllers\SuperAdminController::class, 'siteSettings'])->name('superadmin.site.settings');
    Route::put('/superadmin/site-settings', [\App\Http\Controllers\SuperAdminController::class, 'updateSiteSettings'])->name('superadmin.site.settings.update');
    Route::get('/superadmin/messes/create', [\App\Http\Controllers\SuperAdminController::class, 'createMess'])->name('superadmin.messes.create');
    Route::post('/superadmin/messes', [\App\Http\Controllers\SuperAdminController::class, 'storeMess'])->name('superadmin.messes.store');
    Route::get('/superadmin/messes/{mess}/edit', [\App\Http\Controllers\SuperAdminController::class, 'editMess'])->name('superadmin.messes.edit');
    Route::put('/superadmin/messes/{mess}', [\App\Http\Controllers\SuperAdminController::class, 'updateMess'])->name('superadmin.messes.update');
    Route::post('/superadmin/impersonate/{mess_id}', [\App\Http\Controllers\SuperAdminController::class, 'impersonate'])->name('superadmin.impersonate');
    Route::post('/superadmin/messes/{mess}/deactivate', [\App\Http\Controllers\SuperAdminController::class, 'deactivateMess'])->name('superadmin.messes.deactivate');
    Route::post('/superadmin/messes/{mess}/activate', [\App\Http\Controllers\SuperAdminController::class, 'activateMess'])->name('superadmin.messes.activate');
    Route::get('/superadmin/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('superadmin.activity.logs');
    Route::delete('/superadmin/activity-logs/{activityLog}', [\App\Http\Controllers\ActivityLogController::class, 'destroy'])->name('superadmin.activity.logs.destroy');
    Route::post('/superadmin/activity-logs/bulk-delete', [\App\Http\Controllers\ActivityLogController::class, 'bulkDestroy'])->name('superadmin.activity.logs.bulk.destroy');
    Route::get('/superadmin/activity-logs-trash', [\App\Http\Controllers\ActivityLogController::class, 'trash'])->name('superadmin.activity.logs.trash');
    Route::post('/superadmin/activity-logs/{id}/trash-restore', [\App\Http\Controllers\ActivityLogController::class, 'restoreLog'])->name('superadmin.activity.logs.trash.restore');
    Route::post('/superadmin/activity-logs-trash/restore-all', [\App\Http\Controllers\ActivityLogController::class, 'restoreAll'])->name('superadmin.activity.logs.trash.restore.all');
    Route::post('/superadmin/activity-logs/{id}/hide', [\App\Http\Controllers\ActivityLogController::class, 'hide'])->name('superadmin.activity.logs.hide');
    Route::post('/superadmin/activity-logs/bulk-hide', [\App\Http\Controllers\ActivityLogController::class, 'bulkHide'])->name('superadmin.activity.logs.bulk.hide');
    Route::get('/superadmin/hidden-items', [\App\Http\Controllers\ActivityLogController::class, 'hiddenItems'])->name('superadmin.hidden.items');
    Route::post('/superadmin/activity-logs/{id}/unhide', [\App\Http\Controllers\ActivityLogController::class, 'unhide'])->name('superadmin.activity.logs.unhide');
    Route::post('/superadmin/activity-logs/{activityLog}/restore', [\App\Http\Controllers\ActivityLogController::class, 'restore'])->name('superadmin.activity.logs.restore');
    Route::get('/superadmin/warnings', [\App\Http\Controllers\SuperAdminController::class, 'warnings'])->name('superadmin.warnings');
    Route::get('/superadmin/users/{user}/password/edit', [PasswordController::class, 'editForUser'])->name('superadmin.users.password.edit');
    Route::put('/superadmin/users/{user}/password', [PasswordController::class, 'updateForUser'])->name('superadmin.users.password.update');

    // Mithu's Transaction With Others
    Route::get('/superadmin/other-transactions', [\App\Http\Controllers\OtherPartyTransactionController::class, 'index'])->name('superadmin.other-transactions.index');
    Route::get('/superadmin/other-transactions/create', [\App\Http\Controllers\OtherPartyTransactionController::class, 'create'])->name('superadmin.other-transactions.create');
    Route::post('/superadmin/other-transactions', [\App\Http\Controllers\OtherPartyTransactionController::class, 'store'])->name('superadmin.other-transactions.store');
    Route::get('/superadmin/other-transactions/{account}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'show'])->name('superadmin.other-transactions.show');
    Route::get('/superadmin/other-transactions/{account}/edit', [\App\Http\Controllers\OtherPartyTransactionController::class, 'edit'])->name('superadmin.other-transactions.edit');
    Route::put('/superadmin/other-transactions/{account}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'update'])->name('superadmin.other-transactions.update');
    Route::delete('/superadmin/other-transactions/{account}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'destroy'])->name('superadmin.other-transactions.destroy');
    Route::post('/superadmin/other-transactions/{account}/pin', [\App\Http\Controllers\OtherPartyTransactionController::class, 'togglePin'])->name('superadmin.other-transactions.pin');
    Route::post('/superadmin/other-transactions/{account}/transactions', [\App\Http\Controllers\OtherPartyTransactionController::class, 'storeTransaction'])->name('superadmin.other-transactions.transactions.store');
    Route::put('/superadmin/other-transactions/{account}/transactions/{transaction}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'updateTransaction'])->name('superadmin.other-transactions.transactions.update');
    Route::get('/superadmin/other-transactions/{account}/transactions/{transaction}/voucher', [\App\Http\Controllers\OtherPartyTransactionController::class, 'voucher'])->name('superadmin.other-transactions.voucher');
    Route::delete('/superadmin/other-transactions/{account}/transactions/{transaction}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'destroyTransaction'])->name('superadmin.other-transactions.transactions.destroy');
    Route::get('/superadmin/other-transactions/{account}/pdf', [\App\Http\Controllers\OtherPartyTransactionController::class, 'pdfReport'])->name('superadmin.other-transactions.pdf');
    Route::post('/superadmin/other-transactions/{account}/share', [\App\Http\Controllers\OtherPartyTransactionController::class, 'generateShareLink'])->name('superadmin.other-transactions.share');
    Route::post('/superadmin/other-transactions-categories', [\App\Http\Controllers\OtherPartyTransactionController::class, 'storeCategory'])->name('superadmin.other-transactions.categories.store');
    Route::delete('/superadmin/other-transactions-categories/{category}', [\App\Http\Controllers\OtherPartyTransactionController::class, 'destroyCategory'])->name('superadmin.other-transactions.categories.destroy');

    // Writer Access
    Route::get('/superadmin/writer-access', [\App\Http\Controllers\WriterPortalController::class, 'writerAccess'])->name('superadmin.writer-access.index');
    Route::post('/superadmin/writer-access', [\App\Http\Controllers\WriterPortalController::class, 'storeWriter'])->name('superadmin.writer-access.store');
    Route::put('/superadmin/writer-access/{user}', [\App\Http\Controllers\WriterPortalController::class, 'updateWriter'])->name('superadmin.writer-access.update');
    Route::post('/superadmin/writer-access/{user}/login', [\App\Http\Controllers\WriterPortalController::class, 'impersonateWriter'])->name('superadmin.writer-access.login');
    Route::put('/superadmin/writer-access/{user}/password', [\App\Http\Controllers\WriterPortalController::class, 'resetWriterPassword'])->name('superadmin.writer-access.password');

    // bKash Agent Access
    Route::get('/superadmin/bkash-agents', [\App\Http\Controllers\BkashAgentController::class, 'agentAccess'])->name('superadmin.bkash-agents.index');
    Route::post('/superadmin/bkash-agents', [\App\Http\Controllers\BkashAgentController::class, 'storeAgent'])->name('superadmin.bkash-agents.store');
    Route::put('/superadmin/bkash-agents/{user}', [\App\Http\Controllers\BkashAgentController::class, 'updateAgent'])->name('superadmin.bkash-agents.update');
    Route::post('/superadmin/bkash-agents/{user}/login', [\App\Http\Controllers\BkashAgentController::class, 'impersonateAgent'])->name('superadmin.bkash-agents.login');
});
