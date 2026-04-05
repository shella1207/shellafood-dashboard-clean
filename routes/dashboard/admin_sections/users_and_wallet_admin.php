<?php

use Modules\QidhaWallet\Http\Controllers\ActivityLogsController;
use Modules\QidhaWallet\Http\Controllers\NafathController;
use Modules\QidhaWallet\Http\Controllers\QidhaWalletController;
use Modules\QidhaWallet\Http\Controllers\WalletTransactionController;

Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
            Route::get('/', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'user_dashboard'])->name('dashboard');
            Route::get('disbursement-export/{id}/{type}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManController::class, 'disbursement_export'])->name('disbursement-export');
            Route::get('export', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManController::class, 'export'])->name('export');

            Route::group(['prefix' => 'qidha-wallet', 'as' => 'qidha-wallet.'], function () {
                Route::get('show/{wallet}', [QidhaWalletController::class, 'show'])->name('show');
                Route::get('list', [QidhaWalletController::class, 'index'])->name('list');
                Route::get('list/{status}', [QidhaWalletController::class, 'statusFilter'])->name('list.status');
                Route::get('review/{id}/{status}', [QidhaWalletController::class, 'review'])->name('review');
                Route::post('approve', [QidhaWalletController::class, 'approve'])->name('approve');
                Route::get('{id}/reject', [QidhaWalletController::class, 'reject'])->name('reject');
                Route::get('{id}/lock', [QidhaWalletController::class, 'lock'])->name('lock');
                Route::get('{id}/reactivate', [QidhaWalletController::class, 'reactivate'])->name('reactivate');
                Route::post('admin/qidha-wallet/update', [QidhaWalletController::class, 'update'])->name('update');
                Route::get('contract-pdf/{id}', [QidhaWalletController::class, 'contractPdf'])->name('show.contract');
                Route::get('/transaction', [WalletTransactionController::class, 'index'])->name('transaction');
                Route::get('/activity-logs', [ActivityLogsController::class, 'index'])->name('activity.logs');
                Route::get('/create', [QidhaWalletController::class, 'create'])->name('create');
                Route::post('/store', [QidhaWalletController::class, 'store'])->name('store');
                Route::post('/store-and-send', [QidhaWalletController::class, 'storeAndSendForSignature'])->name('store-and-send');
                // Route::get('/', [\Modules\QidhaWallet\Http\Controllers\Api\QidhaWalletController::class, 'index'])->name('qidhawallet.index');
                Route::post('/nafath/initiate', [\Modules\QidhaWallet\Http\Controllers\Api\NafathAuthController::class, 'initiate'])->name('initiate');
                Route::post('/nafath/sign', [\Modules\QidhaWallet\Http\Controllers\Api\NafathAuthController::class, 'sign'])->name('sign');
                Route::post('/nafath/checkStatus', [\Modules\QidhaWallet\Http\Controllers\Api\NafathAuthController::class, 'checkStatus'])->name('checkStatus');
                Route::post('/nafath/retry', [\Modules\QidhaWallet\Http\Controllers\Api\NafathAuthController::class, 'retry'])->name('retry');
                Route::post('/nafath/cancel', [\Modules\QidhaWallet\Http\Controllers\Api\NafathAuthController::class, 'cancel'])->name('cancel');
                Route::get('signed-contract/{id}', [QidhaWalletController::class, 'signedContractPdf'])->name('show.signed-contract');
            });

            Route::group(['prefix' => 'nafath-request', 'as' => 'nafath-request.'], function () {
                Route::get('/', [NafathController::class, 'index'])->name('index');
            });

            Route::group(['prefix' => 'delegates', 'as' => 'delegates.'], function () {
                Route::get('/select-list', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'get_delegates'])->name('select-list');
                Route::get('/active/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'active'])->name('active');
                Route::get('/reject/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'reject'])->name('reject');
                Route::get('/deactivate/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'deactivate'])->name('deactivate');
                Route::get('/', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'index'])->name('index');
                Route::get('/create', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'create'])->name('create');
                Route::post('/store', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'store'])->name('store');
                Route::post('update-settings', [\App\Domains\Drivers\Http\Controllers\Admin\DelegateController::class, 'update_settings'])->name('update-settings');


            });

            // Subscribed customer Routes
            Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {


                Route::group(['prefix' => 'wallet', 'as' => 'wallet.', 'middleware' => ['module:customer_management']], function () {
                    Route::get('add-fund', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'add_fund_view'])->name('add-fund');
                    Route::post('add-fund', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'add_fund']);
                    Route::post('set-date', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'set_date'])->name('set-date');
                    Route::get('report', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'report'])->name('report');
                    Route::get('export', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'export'])->name('export');
                });

                Route::group(['middleware' => ['module:customer_management']], function () {

                    // Subscribed customer Routes
                    Route::get('subscribed', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'subscribedCustomers'])->name('subscribed');
                    // Route::post('subscriber-search', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'subscriberMailSearch'])->name('subscriberMailSearch');
                    Route::get('subscriber-search', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'subscribed_customer_export'])->name('subscriber-export');

                    Route::get('loyalty-point/report', [\App\Domains\Customers\Http\Controllers\Admin\LoyaltyPointController::class, 'report'])->name('loyalty-point.report');
                    Route::get('loyalty-point/export', [\App\Domains\Customers\Http\Controllers\Admin\LoyaltyPointController::class, 'export'])->name('loyalty-point.export');
                    Route::post('loyalty-point/set-date', [\App\Domains\Customers\Http\Controllers\Admin\LoyaltyPointController::class, 'set_date'])->name('loyalty-point.set-date');
                    Route::get('settings', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'settings'])->name('settings');
                    Route::post('update-settings', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'update_settings'])->name('update-settings');
                    Route::get('export', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'export'])->name('export');
                    Route::get('order-export', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'customer_order_export'])->name('order-export');
                });
            });
            Route::get('customer/select-list', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'get_customers'])->name('customer.select-list');

            Route::group(['prefix' => 'customer', 'as' => 'customer.', 'middleware' => ['module:customer_management']], function () {
                Route::get('list', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'customer_list'])->name('list');
                Route::get('rental-view/{user_id}', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'rentalView'])->name('rental.view');
                Route::get('view/{user_id}', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'view'])->name('view');
                Route::post('search', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'search'])->name('search');
                Route::get('status/{customer}/{status}file-manager', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'status'])->name('status');
            });
            Route::group(['prefix' => 'contact', 'as' => 'contact.', 'middleware' => ['module:customer_management']], function () {
                Route::get('contact-list', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'list'])->name('contact-list');
                Route::get('contact-list-export', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'exportList'])->name('exportList');
                Route::delete('contact-delete/{id}', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('contact-delete');
                Route::get('contact-view/{id}', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'view'])->name('contact-view');
                Route::post('contact-update/{id}', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'update'])->name('contact-update');
                Route::post('contact-send-mail/{id}', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'send_mail'])->name('contact-send-mail');
                Route::post('contact-search', [\App\Domains\Customers\Http\Controllers\Admin\ContactController::class, 'search'])->name('contact-search');
            });
        });
