<?php

        Route::group(['prefix' => 'report', 'as' => 'report.', 'middleware' => ['module:report']], function () {
            Route::get('order', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'order_index'])->name('order');
            Route::get('transaction-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'day_wise_report'])->name('transaction-report');
            Route::get('item-wise-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'item_wise_report'])->name('item-wise-report');
            Route::get('item-wise-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'item_wise_export'])->name('item-wise-export');
            Route::post('item-wise-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'item_search'])->name('item-wise-report-search');
            Route::post('day-wise-report-search', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'day_search'])->name('day-wise-report-search');
            Route::get('day-wise-report-export', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'day_wise_export'])->name('day-wise-report-export');
            Route::get('order-transactions', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'order_transaction'])->name('order-transaction');
            Route::get('earning', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'earning_index'])->name('earning');
            Route::post('set-date', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'set_date'])->name('set-date');
            Route::get('stock-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'stock_report'])->name('stock-report');
            Route::get('low-stock-report', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'low_stock_report'])->name('low-stock-report');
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
            Route::get('generate-statement/{id}', [\App\Domains\Analytics\Http\Controllers\Admin\ReportController::class, 'generate_statement'])->name('generate-statement');
        });

        Route::get('customer/select-list', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'get_customers'])->name('customer.select-list');


        Route::group(['prefix' => 'customer', 'as' => 'customer.', 'middleware' => ['module:customer_management']], function () {
            Route::get('list', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'customer_list'])->name('list');
            Route::get('view/{user_id}', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'view'])->name('view');
            Route::post('search', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'search'])->name('search');
            Route::get('status/{customer}/{status}', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'status'])->name('status');
        });


        Route::group(['prefix' => 'file-manager', 'as' => 'file-manager.'], function () {
            Route::get('/download/{file_name}/{storage?}', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'download'])->name('download');
            Route::get('/index/{folder_path?}//{storage?}', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'index'])->name('index');
            Route::post('/image-upload', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'upload'])->name('image-upload');
            Route::delete('/delete/{file_path}', [\App\Domains\Zones\Http\Controllers\Admin\FileManagerController::class, 'destroy'])->name('destroy');
        });

        // social media login
        Route::group(['prefix' => 'social-login', 'as' => 'social-login.', 'middleware' => ['module:business_settings']], function () {
            Route::get('view', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'viewSocialLogin'])->name('view');
            Route::post('update/{service}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'updateSocialLogin'])->name('update');
        });
        Route::group(['prefix' => 'apple-login', 'as' => 'apple-login.'], function () {
            Route::post('update/{service}', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'updateAppleLogin'])->name('update');
        });
        Route::get('store/report', function () {
            return view('store_report');
        });

        Route::group(['prefix' => 'dispatch', 'as' => 'dispatch.'], function () {
            Route::get('/', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'dispatch_dashboard'])->name('dashboard');
            Route::group(['middleware' => ['module:order']], function () {
                Route::get('list/{module?}/{status?}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'dispatch_list'])->name('list');
                Route::get('parcel/list/{module?}/{status?}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'parcel_dispatch_list'])->name('parcel.list');
                Route::get('order/details/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'details'])->name('order.details');
                Route::get('order/generate-invoice/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'generate_invoice'])->name('order.generate-invoice');
            });
        });
