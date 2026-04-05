<?php

        Route::group(['prefix' => 'transactions', 'as' => 'transactions.'], function () {
            Route::get('/', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'transaction_dashboard'])->name('dashboard');
            Route::get('order/details/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'details'])->name('order.details');
            Route::get('parcel/order/details/{id}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'order_details'])->name('parcel.order.details');
            Route::get('order/generate-invoice/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'generate_invoice'])->name('order.generate-invoice');
            Route::get('customer/view/{user_id}', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'view'])->name('customer.view');
            Route::get('item/view/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'view'])->name('item.view');
            Route::group(['prefix' => 'report', 'as' => 'report.', 'middleware' => ['module:report']], function () {
                Route::get('order', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'order_index'])->name('order');
                Route::get('day-wise-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'day_wise_report'])->name('day-wise-report');
                Route::get('item-wise-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'item_wise_report'])->name('item-wise-report');
                Route::get('item-wise-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'item_wise_export'])->name('item-wise-export');
                Route::post('item-wise-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'item_search'])->name('item-wise-report-search');
                Route::post('day-wise-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'day_search'])->name('day-wise-report-search');
                Route::get('day-wise-report-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'day_wise_export'])->name('day-wise-report-export');
                Route::get('order-transactions', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'order_transaction'])->name('order-transaction');
                Route::get('earning', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'earning_index'])->name('earning');
                Route::post('set-date', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'set_date'])->name('set-date');
                Route::get('stock-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'stock_report'])->name('stock-report');
                Route::post('stock-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'stock_search'])->name('stock-search');
                Route::get('stock-wise-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'stock_wise_export'])->name('stock-wise-report-export');
                Route::get('order-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'order_report'])->name('order-report');
                Route::post('order-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'search_order_report'])->name('search_order_report');
                Route::get('order-report-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'order_report_export'])->name('order-report-export');
                Route::get('store-wise-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_summary_report'])->name('store-summary-report');
                Route::post('store-summary-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_summary_search'])->name('store-summary-report-search');
                Route::get('store-summary-report-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_summary_export'])->name('store-summary-report-export');
                Route::get('store-wise-sales-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_sales_report'])->name('store-sales-report');
                Route::get('store-wise-sales-report-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_sales_export'])->name('store-sales-report-export');
                Route::get('store-wise-order-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_order_report'])->name('store-order-report');
                Route::post('store-wise-order-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_order_search'])->name('store-order-report-search');
                Route::get('store-wise-order-report-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'store_order_export'])->name('store-order-report-export');
                Route::get('expense-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'expense_report'])->name('expense-report');
                Route::get('expense-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'expense_export'])->name('expense-export');
                Route::post('expense-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'expense_search'])->name('expense-report-search');
                Route::get('low-stock-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'low_stock_report'])->name('low-stock-report');
                Route::post('low-stock-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'low_stock_search'])->name('low-stock-search');
                Route::get('low-stock-wise-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'low_stock_wise_export'])->name('low-stock-wise-report-export');
                Route::get('disbursement-report/{tab?}', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'disbursement_report'])->name('disbursement_report');
                Route::get('disbursement-report-export/{type}/{tab?}', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'disbursement_report_export'])->name('disbursement_report_export');
            });

            Route::group(['prefix' => 'account-transaction', 'as' => 'account-transaction.', 'middleware' => ['module:collect_cash']], function () {
                Route::get('list', [\App\Domains\Payments\Http\Controllers\Admin\AccountTransactionController::class, 'index'])->name('index');
                Route::post('store', [\App\Domains\Payments\Http\Controllers\Admin\AccountTransactionController::class, 'store'])->name('store');
                Route::get('details/{id}', [\App\Domains\Payments\Http\Controllers\Admin\AccountTransactionController::class, 'show'])->name('view');
                Route::delete('delete/{id}', [\App\Domains\Payments\Http\Controllers\Admin\AccountTransactionController::class, 'distroy'])->name('delete');
                Route::post('search', 'EmployeeController@search')->name('search');
                Route::get('export', [\App\Domains\Payments\Http\Controllers\Admin\AccountTransactionController::class, 'export_account_transaction'])->name('export');
                Route::post('search', [\App\Domains\Payments\Http\Controllers\Admin\AccountTransactionController::class, 'search_account_transaction'])->name('search');
            });

            Route::resource('provide-deliveryman-earnings', '\App\Domains\Drivers\Http\Controllers\Admin\ProvideDMEarningController')->middleware('module:provide_dm_earning');
            Route::get('export-deliveryman-earnings', [\App\Domains\Drivers\Http\Controllers\Admin\ProvideDMEarningController::class, 'dm_earning_list_export'])->name('export-deliveryman-earning');
            Route::post('deliveryman-earnings-search', [\App\Domains\Drivers\Http\Controllers\Admin\ProvideDMEarningController::class, 'search_deliveryman_earning'])->name('search-deliveryman-earning');

            Route::group(['prefix' => 'store', 'as' => 'store.'], function () {
                Route::get('view/{store}/{tab?}/{sub_tab?}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'view'])->name('view');
                Route::post('status-filter', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'status_filter'])->name('status-filter');
                Route::post('withdraw-status/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdrawStatus'])->name('withdraw_status');
                Route::get('withdraw_list', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw'])->name('withdraw_list');
                Route::post('withdraw_search', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_search'])->name('withdraw_search');
                Route::get('withdraw_export', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_export'])->name('withdraw_export');
                Route::get('withdraw-view/{withdraw_id}/{seller_id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_view'])->name('withdraw_view');
                Route::get('get-Withdraw-Details', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'getWithdrawDetails'])->name('getWithdrawDetails');
            });

            Route::group(['prefix' => 'withdraw-method', 'as' => 'withdraw-method.'], function () {
                Route::get('list', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'list'])->name('list');
                Route::get('create', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'create'])->name('create');
                Route::post('store', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'store'])->name('store');
                Route::get('edit/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'edit'])->name('edit');
                Route::put('update', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'update'])->name('update');
                Route::delete('delete/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'delete'])->name('delete');
                Route::post('status-update', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'status_update'])->name('status-update');
                Route::post('default-status-update', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'default_status_update'])->name('default-status-update');
                Route::get('get-method-info', [\App\Domains\Merchants\Http\Controllers\Admin\WithdrawalMethodController::class, 'getMethodInfo'])->name('getMethodInfo');
            });

            Route::group(['prefix' => 'store-disbursement', 'as' => 'store-disbursement.', 'middleware' => ['module:account']], function () {
                Route::get('list', [\App\Domains\Merchants\Http\Controllers\Admin\StoreDisbursementController::class, 'list'])->name('list');
                Route::get('details/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\StoreDisbursementController::class, 'view'])->name('view');
                Route::get('status', [\App\Domains\Merchants\Http\Controllers\Admin\StoreDisbursementController::class, 'status'])->name('status');
                Route::get('change-status/{id}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\StoreDisbursementController::class, 'statusById'])->name('change-status');
                Route::get('export/{id}/{type?}', [\App\Domains\Merchants\Http\Controllers\Admin\StoreDisbursementController::class, 'export'])->name('export');
            });
            Route::group(['prefix' => 'dm-disbursement', 'as' => 'dm-disbursement.', 'middleware' => ['module:account']], function () {
                Route::get('list', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManDisbursementController::class, 'list'])->name('list');
                Route::get('details/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManDisbursementController::class, 'view'])->name('view');
                Route::get('export/{id}/{type?}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManDisbursementController::class, 'export'])->name('export');
                Route::get('status', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManDisbursementController::class, 'status'])->name('status');
                Route::get('change-status/{id}/{status}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManDisbursementController::class, 'statusById'])->name('change-status');
                Route::get('export/{id}/{type?}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryManDisbursementController::class, 'export'])->name('export');
            });
        });
