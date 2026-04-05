<?php

Route::get('/test', function () {});
// Route::get('drivemond-panel', 'DriveMondController@drivemondExternalLogin')->name('drivemond-panel');
Route::get('get-all-stores', [\App\Domains\Merchants\Http\Controllers\Admin\VendorController::class, 'get_all_stores'])->name('get_all_stores');
Route::get('lang/{locale}', [\App\Domains\Zones\Http\Controllers\Admin\LanguageController::class, 'lang'])->name('lang');
Route::get('settings', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'settings'])->name('settings');
Route::post('settings', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'settings_update']);
Route::post('settings-password', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'settings_password_update'])->name('settings-password');
Route::get('/get-store-data', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'store_data'])->name('get-store-data');
Route::post('remove_image', [\App\Domains\Zones\Http\Controllers\Admin\BusinessSettingsController::class, 'remove_image'])->name('remove_image');
Route::get('system-currency', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'system_currency'])->name('system_currency');
//dashboard
Route::get('/', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('maintenance-mode', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'maintenance_mode'])->name('maintenance-mode');
Route::get('landing-page', [\App\Domains\Zones\Http\Controllers\Admin\SystemController::class, 'landing_page'])->name('landing-page');

Route::group(['prefix' => 'parcel', 'as' => 'parcel.', 'middleware' => ['module:parcel']], function () {
    Route::get('category/status/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelCategoryController::class, 'status'])->name('category.status');
    Route::resource('category', '\App\Domains\Zones\Http\Controllers\Admin\ParcelCategoryController');
    Route::get('orders/{status}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'orders'])->name('orders');
    Route::get('orders/export/{status}/{file_type}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'parcel_orders_export'])->name('parcel_orders_export');
    Route::get('details/{id}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'order_details'])->name('order.details');
    Route::get('settings', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'settings'])->name('settings');
    Route::post('settings', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'update_settings'])->name('update.settings');
    Route::get('dispatch/{status}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'dispatch_list'])->name('list');
    Route::post('instruction', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'instruction'])->name('instruction');
    Route::get('/instruction/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'instruction_status'])->name('instruction_status');
    Route::put('instruction_edit/', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'instruction_edit'])->name('instruction_edit');
    Route::delete('instruction_delete/{id}', [\App\Domains\Zones\Http\Controllers\Admin\ParcelController::class, 'instruction_delete'])->name('instruction_delete');
});

Route::group(['prefix' => 'dashboard-stats', 'as' => 'dashboard-stats.'], function () {
    Route::post('order', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'order'])->name('order');
    Route::post('zone', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'zone'])->name('zone');
    Route::post('user-overview', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'user_overview'])->name('user-overview');
    Route::post('commission-overview', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'commission_overview'])->name('commission-overview');
    Route::post('business-overview', [\App\Domains\Analytics\Http\Controllers\Admin\DashboardController::class, 'business_overview'])->name('business-overview');
});
