<?php

use App\Http\Controllers\Api\BkashAgentApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    abort_unless($request->isSecure() || ! app()->environment('production'), 426, 'HTTPS connection required.');
    $user = $request->user();
    abort_unless($user->isBkashAgent() && $user->currentAccessToken()?->can('bkash:read'), 403);

    return response()->json([
        'data' => [
            'name' => $user->name,
            'organization_name' => $user->bkashSettings?->organization_name,
        ],
    ]);
});

Route::middleware('auth:sanctum')->prefix('v1/bkash-agent')->name('api.v1.bkash-agent.')->group(function () {
    Route::get('/summary', [BkashAgentApiController::class, 'summary'])->name('summary');
    Route::get('/accounts', [BkashAgentApiController::class, 'accounts'])->name('accounts');
    Route::get('/parties', [BkashAgentApiController::class, 'parties'])->name('parties');
    Route::get('/vouchers', [BkashAgentApiController::class, 'vouchers'])->name('vouchers');
});
