<?php

Route::group(['prefix' => 'promotional-banner', 'as' => 'promotional-banner.', 'middleware' => ['module:banner']], function () {
    Route::get('add-new', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_index'])->name('add-new');
    Route::get('add-video', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_video'])->name('add-video');
    Route::post('store', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_store'])->name('store');
    Route::get('edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_edit'])->name('edit');
    Route::post('update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_update'])->name('update');
    Route::get('update-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_status'])->name('update-status');
    Route::delete('delete/{banner}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_destroy'])->name('delete');
    Route::get('add-why-choose', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'promotional_why_choose'])->name('add-why-choose');
    Route::post('why-choose/store', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'why_choose_store'])->name('why-choose-store');
    Route::get('why-choose/edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'why_choose_edit'])->name('why-choose-edit');
    Route::post('why-choose/update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'why_choose_update'])->name('why-choose-update');
    Route::get('why-choose/update-status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'why_choose_status'])->name('why-choose-status-update');
    Route::delete('why-choose/delete/{banner}', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'why_choose_destroy'])->name('why-choose-delete');
    Route::post('video-content/store', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'video_content_store'])->name('video-content-store');
    Route::post('video-image/store', [\App\Domains\Zones\Http\Controllers\Admin\OtherBannerController::class, 'video_image_store'])->name('video-image-store');
});

Route::group(['prefix' => 'campaign', 'as' => 'campaign.', 'middleware' => ['module:campaign']], function () {
    Route::get('{type}/add-new', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'index'])->name('add-new');
    Route::post('store/basic', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'storeBasic'])->name('store-basic');
    Route::post('store/item', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'storeItem'])->name('store-item');
    Route::get('{type}/edit/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'edit'])->name('edit');
    Route::get('{type}/view/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'view'])->name('view');
    Route::post('basic/update/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'update'])->name('update-basic');
    Route::post('item/update/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'updateItem'])->name('update-item');
    Route::get('remove-store/{campaign}/{store}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'remove_store'])->name('remove-store');
    Route::post('add-store/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'addstore'])->name('addstore');
    Route::get('{type}/list', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'list'])->name('list');
    Route::get('status/{type}/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'status'])->name('status');
    Route::delete('delete/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'delete'])->name('delete');
    Route::delete('item/delete/{campaign}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'delete_item'])->name('delete-item');
    Route::post('basic-search', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'searchBasic'])->name('searchBasic');
    Route::post('item-search', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'searchItem'])->name('searchItem');
    Route::get('store-confirmation/{campaign}/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'store_confirmation'])->name('store_confirmation');
    Route::get('basic-campaign-export', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'basic_campaign_export'])->name('basic_campaign_export');
    Route::get('item-campaign-export', [\App\Domains\Zones\Http\Controllers\Admin\CampaignController::class, 'item_campaign_export'])->name('item_campaign_export');
});

Route::group(['prefix' => 'flash-sale', 'as' => 'flash-sale.'], function () {
    Route::get('add-new', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'index'])->name('add-new');
    Route::post('store', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'store'])->name('store');
    Route::get('edit/{id}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'edit'])->name('edit');
    Route::post('update/{id}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'update'])->name('update');
    Route::get('publish/{id}/{publish}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'publish'])->name('publish');
    Route::delete('delete/{id}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'delete'])->name('delete');
    Route::get('add-product/{id}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'add_product'])->name('add-product');
    Route::post('store-product', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'store_product'])->name('store-product');
    Route::delete('delete-product/{id}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'delete_product'])->name('delete-product');
    Route::get('status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\FlashSaleController::class, 'status_product'])->name('status-product');
});
