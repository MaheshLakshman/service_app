<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AuthController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Protected Routes
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('organizations', \App\Http\Controllers\Admin\OrganizationController::class);
        Route::resource('locations', \App\Http\Controllers\Admin\LocationController::class);
        Route::resource('accounts', \App\Http\Controllers\Admin\AccountController::class);
        Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
        Route::resource('plans', \App\Http\Controllers\Admin\PlanController::class);
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);
        Route::resource('units', \App\Http\Controllers\Admin\UnitController::class);
        
         // Subscription & Usage
        Route::resource('subscriptions', \App\Http\Controllers\Admin\SubscriptionController::class);
        Route::resource('usages', \App\Http\Controllers\Admin\UsageController::class);

        // Financials
        Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class);
        Route::resource('adjustments', \App\Http\Controllers\Admin\AdjustmentController::class);
        Route::resource('ledger-entries', \App\Http\Controllers\Admin\LedgerEntryController::class)->only(['index', 'show']);
        
        // Configuration
        Route::resource('taxes', \App\Http\Controllers\Admin\TaxController::class);
        Route::resource('discounts', \App\Http\Controllers\Admin\DiscountController::class);
        Route::resource('service-rules', \App\Http\Controllers\Admin\ServiceRuleController::class);
        
        Route::resource('units', \App\Http\Controllers\Admin\UnitController::class);
        
        // AJAX Helpers
        Route::get('/ajax/organizations/{organization}/locations', function (\App\Models\Organization $organization) {
            return $organization->locations()->orderBy('name')->get()->map(function($loc) {
                return [
                    'id' => $loc->id,
                    'name' => $loc->name,
                    'type' => $loc->type
                ];
            });
        })->name('ajax.org.locations');

        Route::get('/ajax/accounts/{account}/locations', function (\App\Models\Account $account) {
            return $account->locations()->orderBy('name')->get()->map(function($loc) {
                return [
                    'id' => $loc->id,
                    'name' => $loc->name,
                    'type' => $loc->type
                ];
            });
        })->name('ajax.account.locations');

        Route::get('/ajax/accounts/{account}/active-subscriptions', [\App\Http\Controllers\Admin\UsageController::class, 'getAccountSubscriptions'])->name('ajax.account.subscriptions');

        Route::get('/ajax/organizations/{organization}/parent-locations', [\App\Http\Controllers\Admin\LocationController::class, 'getParents'])->name('ajax.org.parents');
        
        // Billing Routes
        Route::resource('billing-runs', \App\Http\Controllers\Admin\BillingRunController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('taxes', \App\Http\Controllers\Admin\TaxController::class);
        Route::resource('discounts', \App\Http\Controllers\Admin\DiscountController::class);
        Route::resource('adjustments', \App\Http\Controllers\Admin\AdjustmentController::class)->except(['create', 'edit', 'update']);
        Route::resource('charges', \App\Http\Controllers\Admin\ChargeController::class)->only(['index']);
        Route::get('bills/{bill}', [\App\Http\Controllers\Admin\BillController::class, 'show'])->name('bills.show');
        
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
