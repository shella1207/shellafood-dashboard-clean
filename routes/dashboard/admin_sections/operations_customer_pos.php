<?php

        // Delivery Company Management
        Route::group(['prefix' => 'delivery-company', 'as' => 'delivery-company.'], function () {
            Route::get('/', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'index'])->name('index');
            Route::get('create', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'create'])->name('create');
            Route::post('store', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'store'])->name('store');
            Route::get('show/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'show'])->name('show');
            Route::get('edit/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'edit'])->name('edit');
            Route::put('update/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'update'])->name('update');
            Route::delete('destroy/{id}', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'destroy'])->name('destroy');
            Route::get('get-delivery-companies', [\App\Domains\Drivers\Http\Controllers\Admin\DeliveryCompanyController::class, 'getDeliveryCompanies'])->name('get-delivery-companies');
        });

        // Subscribed customer Routes
        Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {



            Route::group(['prefix' => 'wallet', 'as' => 'wallet.', 'middleware' => ['module:customer_wallet']], function () {
                Route::get('add-fund', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'add_fund_view'])->name('add-fund');
                Route::post('add-fund', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'add_fund']);
                Route::get('report', [\App\Domains\Customers\Http\Controllers\Admin\CustomerWalletController::class, 'report'])->name('report');
            });
            Route::group(['middleware' => ['module:customer_management']], function () {

                // Subscribed customer Routes
                Route::get('subscribed', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'subscribedCustomers'])->name('subscribed');
                // Route::post('subscriber-search', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'subscriberMailSearch'])->name('subscriberMailSearch');
                Route::get('subscriber-search', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'subscribed_customer_export'])->name('subscriber-export');

                Route::get('loyalty-point/report', [\App\Domains\Customers\Http\Controllers\Admin\LoyaltyPointController::class, 'report'])->name('loyalty-point.report');
                Route::get('settings', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'settings'])->name('settings');
                Route::post('update-settings', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'update_settings'])->name('update-settings');
                Route::get('export', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'export'])->name('export');
                Route::get('order-export', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'customer_order_export'])->name('order-export');
                Route::get('trip-export', [\App\Domains\Customers\Http\Controllers\Admin\CustomerController::class, 'customer_trip_export'])->name('trip-export');
            });
        });
        //Pos system
        Route::group(['prefix' => 'pos', 'as' => 'pos.'], function () {
            Route::post('variant_price', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'variant_price'])->name('variant_price');
            Route::group(['middleware' => ['module:pos']], function () {
                Route::get('/', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'index'])->name('index');
                Route::get('quick-view', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'quick_view'])->name('quick-view');
                Route::post('item-stock-view', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'item_stock_view'])->name('item_stock_view');
                Route::post('item-stock-view-update', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'item_stock_view_update'])->name('item_stock_view_update');
                Route::get('quick-view-cart-item', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'quick_view_card_item'])->name('quick-view-cart-item');
                Route::post('add-to-cart', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'addToCart'])->name('add-to-cart');
                Route::post('remove-from-cart', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'removeFromCart'])->name('remove-from-cart');
                Route::post('cart-items', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'cart_items'])->name('cart_items');
                Route::post('single-items', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'single_items'])->name('single_items');
                Route::post('update-quantity', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'updateQuantity'])->name('updateQuantity');
                Route::post('empty-cart', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'emptyCart'])->name('emptyCart');
                Route::post('tax', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'update_tax'])->name('tax');
                Route::post('discount', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'update_discount'])->name('discount');
                Route::get('customers', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'get_customers'])->name('customers');
                Route::post('order', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'place_order'])->name('order');
                Route::get('invoice/{id}', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'generate_invoice']);
                Route::post('customer-store', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'customer_store'])->name('customer-store');
                Route::post('add-delivery-address', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'addDeliveryInfo'])->name('add-delivery-address');
                Route::get('data', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'extra_charge'])->name('extra_charge');
                Route::get('get-user-data', [\App\Domains\Customers\Http\Controllers\Admin\POSController::class, 'getUserData'])->name('getUserData');
            });
        });

        Route::group(['prefix' => 'reviews', 'as' => 'reviews.', 'middleware' => ['module:customer_management']], function () {
            Route::get('list', [\App\Domains\Customers\Http\Controllers\Admin\ReviewsController::class, 'list'])->name('list');
            Route::post('search', [\App\Domains\Customers\Http\Controllers\Admin\ReviewsController::class, 'search'])->name('search');
        });
