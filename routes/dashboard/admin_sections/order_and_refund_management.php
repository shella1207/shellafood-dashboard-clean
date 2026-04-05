<?php

Route::get('order/generate-invoice/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'generate_invoice'])->name('order.generate-invoice');
Route::get('order/print-invoice/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'print_invoice'])->name('order.print-invoice');
Route::get('order/status', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'status'])->name('order.status');
Route::get('order/offline-payment', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'offline_payment'])->name('order.offline_payment');
Route::group(['prefix' => 'order', 'as' => 'order.', 'middleware' => ['module:order']], function () {
    Route::get('list/{status}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'list'])->name('list');
    Route::get('details/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'details'])->name('details');
    Route::get('all-details/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'all_details'])->name('all-details');

    // Route::put('status-update/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'status'])->name('status-update');
    Route::get('view/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'view'])->name('view');
    Route::post('update-shipping/{order}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'update_shipping'])->name('update-shipping');
    Route::delete('delete/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'delete'])->name('delete');

    Route::get('add-delivery-man/{order_id}/{delivery_man_id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'add_delivery_man'])->name('add-delivery-man');
    Route::get('payment-status', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'payment_status'])->name('payment-status');

    Route::post('add-payment-ref-code/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'add_payment_ref_code'])->name('add-payment-ref-code');
    Route::post('add-order-proof/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'add_order_proof'])->name('add-order-proof');
    Route::get('remove-proof-image', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'remove_proof_image'])->name('remove-proof-image');
    Route::get('store-filter/{store_id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'restaurnt_filter'])->name('order-store-filter');
    Route::get('filter/reset', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'filter_reset']);
    Route::post('filter', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'filter'])->name('filter');
    Route::get('search', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'search'])->name('search');
    Route::post('store/search', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'store_order_search'])->name('store-search');
    Route::get('store/export', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'store_order_export'])->name('store-export');
    //order update
    Route::post('add-to-cart', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'add_to_cart'])->name('add-to-cart');
    Route::post('remove-from-cart', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'remove_from_cart'])->name('remove-from-cart');
    Route::get('update/{order}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'update'])->name('update');
    Route::get('edit-order/{order}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'edit'])->name('edit');
    Route::get('quick-view', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'quick_view'])->name('quick-view');
    Route::get('quick-view-cart-item', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'quick_view_cart_item'])->name('quick-view-cart-item');
    Route::get('export-orders/{file_type}/{status}/{type}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'export_orders'])->name('export');

    Route::get('offline/payment/list/{status}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'offline_verification_list'])->name('offline_verification_list');
});

// Refund
Route::group(['prefix' => 'refund', 'as' => 'refund.', 'middleware' => ['module:order']], function () {
    Route::get('settings', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'refund_settings'])->name('refund_settings');
    Route::get('refund_mode', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'refund_mode'])->name('refund_mode');
    Route::post('refund_reason', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'refund_reason'])->name('refund_reason');
    Route::get('/status/{id}/{status}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'reason_status'])->name('reason_status');
    Route::put('reason_edit/', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'reason_edit'])->name('reason_edit');
    Route::delete('reason_delete/{id}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'reason_delete'])->name('reason_delete');
    Route::put('order_refund_rejection/', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'order_refund_rejection'])->name('order_refund_rejection');
    Route::get('/{status}', [\App\Domains\Orders\Http\Controllers\Admin\OrderController::class, 'list'])->name('refund_attr');
});
