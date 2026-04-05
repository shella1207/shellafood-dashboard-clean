<?php

Route::group(['prefix' => 'message', 'as' => 'message.'], function () {
    Route::get('list', [\App\Domains\Customers\Http\Controllers\Admin\ConversationController::class, 'list'])->name('list');
    Route::post('store/{user_id}', [\App\Domains\Customers\Http\Controllers\Admin\ConversationController::class, 'store'])->name('store');
    Route::get('view/{conversation_id}/{user_id}', [\App\Domains\Customers\Http\Controllers\Admin\ConversationController::class, 'view'])->name('view');
    Route::post('delete/{message_id}', [\App\Domains\Customers\Http\Controllers\Admin\ConversationController::class, 'delete'])->name('delete');
});

Route::group(['prefix' => 'store', 'as' => 'store.'], function () {
    Route::get('get-stores-data/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_store_data'])->name('get-stores-data');
    Route::get('store-filter/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'store_filter'])->name('store-filter');
    Route::get('get-account-data/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_account_data'])->name('get-account-data');
    Route::get('get-stores-by-cat/{category?}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_stores_by_category'])->name('get-stores-by-cat');
    Route::get('get-stores', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_stores'])->name('get-stores');
    Route::get('get-providers', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_providers'])->name('get-providers');
    Route::get('get-addons', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_addons'])->name('get_addons');
    Route::group(['middleware' => ['module:store']], function () {
        Route::get('update-application/{id}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'update_application'])->name('application');
        Route::get('add', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'index'])->name('add');
        Route::post('store', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'store'])->name('store');
        Route::get('edit/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'edit'])->name('edit');
        Route::post('update/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'update'])->name('update');
        Route::post('discount/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'discountSetup'])->name('discount');
        Route::post('update-settings/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'updateStoreSettings'])->name('update-settings');
        Route::post('update-meta-data/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'updateStoreMetaData'])->name('update-meta-data');
        Route::delete('delete/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'destroy'])->name('delete');
        Route::delete('clear-discount/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'cleardiscount'])->name('clear-discount');
        // Route::get('view/{store}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'view'])->name('view_tab');
        Route::get('disbursement-export/{id}/{type}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'disbursement_export'])->name('disbursement-export');
        Route::get('view/{store}/{tab?}/{sub_tab?}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'view'])->name('view');
        Route::get('list', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'list'])->name('list');
        Route::get('pending-requests', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'pending_requests'])->name('pending-requests');
        Route::get('deny-requests', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'deny_requests'])->name('deny-requests');
        Route::post('search', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'search'])->name('search');
        Route::get('export', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'export'])->name('export');
        Route::get('store-wise-reviwe-export', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'store_wise_reviwe_export'])->name('store_wise_reviwe_export');
        Route::get('export/cash/{type}/{store_id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'cash_export'])->name('cash_export');
        Route::get('export/order/{type}/{store_id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'order_export'])->name('order_export');
        Route::get('export/withdraw/{type}/{store_id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_trans_export'])->name('withdraw_trans_export');
        Route::get('status/{store}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'status'])->name('status');
        Route::get('featured/{store}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'featured'])->name('featured');
        Route::get('toggle-settings-status/{store}/{status}/{menu}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'store_status'])->name('toggle-settings');
        Route::post('status-filter', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'status_filter'])->name('status-filter');



        Route::get('recommended-store', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'recommended_store'])->name('recommended_store');
        Route::get('recommended-store-add', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'recommended_store_add'])->name('recommended_store_add');
        Route::get('recommended-store-status/{id}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'recommended_store_status'])->name('recommended_store_status');
        Route::delete('recommended-store-remove/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'recommended_store_remove'])->name('recommended_store_remove');
        Route::get('shuffle-recommended-store/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'shuffle_recommended_store'])->name('shuffle_recommended_store');

        Route::get('selected-stores', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'selected_stores'])->name('selected_stores');


        //Import and export
        Route::get('bulk-import', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'bulk_import_index'])->name('bulk-import');
        Route::post('bulk-import', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'bulk_import_data']);
        Route::get('bulk-export', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'bulk_export_index'])->name('bulk-export-index');
        Route::post('bulk-export', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'bulk_export_data'])->name('bulk-export');
        //Store shcedule
        Route::post('add-schedule', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'add_schedule'])->name('add-schedule');
        Route::get('remove-schedule/{store_schedule}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'remove_schedule'])->name('remove-schedule');
    });

    Route::group(['middleware' => ['module:withdraw_list']], function () {
        Route::post('withdraw-status/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdrawStatus'])->name('withdraw_status');
        Route::get('withdraw_list', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw'])->name('withdraw_list');
        Route::post('withdraw_search', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_search'])->name('withdraw_search');
        Route::get('withdraw_export', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_export'])->name('withdraw_export');
        Route::get('withdraw-view/{withdraw_id}/{seller_id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'withdraw_view'])->name('withdraw_view');
    });

    // message
    Route::get('message/{conversation_id}/{user_id}', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'conversation_view'])->name('message-view');
    Route::get('message/list', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'conversation_list'])->name('message-list');
});
