<?php

// Route::get('category/get_categories', [CategoryController::class, 'get_categories']);

Route::post('item/variant-price', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'variant_price'])->name('item.variant-price');

Route::group(['prefix' => 'item', 'as' => 'item.', 'middleware' => ['module:item']], function () {
    Route::get('add-new', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'index'])->name('add-new');
    Route::post('variant-combination', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'variant_combination'])->name('variant-combination');
    Route::post('store', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'store'])->name('store');
    Route::get('edit/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'edit'])->name('edit');
    Route::post('update/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'update'])->name('update');
    Route::get('list', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'list'])->name('list');
    Route::delete('delete/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'delete'])->name('delete');
    Route::get('status/{id}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'status'])->name('status');
    Route::get('review-status/{id}/{status}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'reviews_status'])->name('reviews.status');
    Route::post('search', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'search'])->name('search');
    Route::post('store/{store_id}/search', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'search_store'])->name('store-search');
    Route::get('reviews', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'review_list'])->name('reviews');
    // Route::post('reviews/search', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'review_search'])->name('reviews.search');
    Route::get('remove-image', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'remove_image'])->name('remove-image');
    Route::get('view/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'view'])->name('view');
    Route::get('store-item-export', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'store_item_export'])->name('store-item-export');
    Route::get('reviews-export', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'reviews_export'])->name('reviews_export');
    Route::get('item-wise-reviews-export', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'item_wise_reviews_export'])->name('item_wise_reviews_export');

    Route::get('new/item/list', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'approval_list'])->name('approval_list');
    Route::get('approved', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'approved'])->name('approved');
    Route::get('product_denied', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'deny'])->name('deny');
    Route::get('requested/item/view/{id}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'requested_item_view'])->name('requested_item_view');
    Route::get('product-gallery', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'product_gallery'])->name('product_gallery');

    // Route::get('/admin/get-profit-classes', [ProfitClassController::class, 'getProfitClasses'])->name('admin.get-profit-classes');

    //ajax request
    Route::get('get-profit-classes/{category_id?}', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_profit_classes'])->name('get-profit-classes');
    Route::get('get-tax-classes', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_tax_classes'])->name('get-tax-classes');
    // Route::get('get-profit-classes', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_profit_classes'])->name('get-profit-classes');
    Route::get('get-categories', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_categories'])->name('get-categories');
    Route::get('get-items', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_items'])->name('getitems');
    Route::get('get-items-flashsale', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_items_flashsale'])->name('getitems-flashsale');
    Route::post('food-variation-generate', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'food_variation_generator'])->name('food-variation-generate');
    Route::post('variation-generate', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'variation_generator'])->name('variation-generate');


    Route::get('export', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'export'])->name('export');

    //Mainul
    Route::get('get-variations', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_variations'])->name('get-variations');
    Route::get('get-stock', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'get_stock'])->name('get_stock');
    Route::post('stock-update', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'stock_update'])->name('stock-update');

    //Import and export
    Route::get('bulk-import', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'bulk_import_index'])->name('bulk-import');
    Route::post('bulk-import', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'bulk_import_data']);
    Route::get('bulk-export', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'bulk_export_index'])->name('bulk-export-index');
    Route::post('bulk-export', [\App\Domains\Merchants\Http\Controllers\Admin\ItemController::class, 'bulk_export_data'])->name('bulk-export');
});
