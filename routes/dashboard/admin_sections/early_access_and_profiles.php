<?php

Route::prefix('offer')->name('offer.')->group(function () {
    Route::get('/', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'index'])->name('index');
    Route::get('create', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'create'])->name('create');
    Route::post('/', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'store'])->name('store');
    Route::get('{id}', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'view'])->name('view');
    Route::get('{id}/edit', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'edit'])->name('edit');
    Route::put('{id}', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'update'])->name('update');
    Route::delete('{id}', [\App\Domains\Merchants\Http\Controllers\Admin\OfferController::class, 'destroy'])->name('destroy');
});

Route::group(['prefix' => 'investors', 'as' => 'investors.'], function () {
    Route::get('/pending-requests', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'pending_requests'])->name('pending-requests');
    Route::get('/nafath-requests', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'nafath'])->name('nafath-requests');
    Route::get('/list', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'list'])->name('list');
    Route::get('update-application/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'update_application'])->name('application');
    Route::get('/deny-requests', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'deny_requests'])->name('deny-requests');
    Route::delete('/delete/{id}', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'destroyblade'])->name('delete');
    Route::get('/create', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'create'])->name('create');
    Route::post('/store', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'storeblade'])->name('store');
    Route::post('/initiate', [\App\Domains\Auth\Http\Controllers\Api\V1\InvestorAuthController::class, 'initiate'])->name('initiate');
    Route::post('/check-status', [\App\Domains\Auth\Http\Controllers\Api\V1\InvestorAuthController::class, 'checkStatus'])->name('check-status');
    Route::post('/sign', [\App\Domains\Auth\Http\Controllers\Api\V1\InvestorAuthController::class, 'sign'])->name('sign');
    Route::post('/register', [\App\Domains\Auth\Http\Controllers\Api\V1\InvestorAuthController::class, 'register'])->name('register');
    Route::get('/{id}', [\App\Domains\Zones\Http\Controllers\Api\V1\InvestorController::class, 'showplade'])->name('view');
});

Route::group(['prefix' => 'portal-logistice', 'as' => 'portallogistice.'], function () {
    Route::get('/pending-requests', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'pending_requests'])->name('pending-requests');
    Route::get('/nafath-requests', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'nafath'])->name('nafath-requests');
    Route::get('/list', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'list'])->name('list');
    Route::get('update-application/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'update_application'])->name('application');
    Route::get('/deny-requests', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'deny_requests'])->name('deny-requests');
    Route::delete('/delete/{id}', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'destroyblade'])->name('delete');
    Route::get('create', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'create'])->name('create');
    Route::post('store', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'storeblade'])->name('store');
    Route::get('contract-settings', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'contractSettings'])->name('contract-settings');
    Route::post('contract-settings/update', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'updateContractSettings'])->name('contract-settings.update');
    Route::post('/initiate', [\App\Domains\Auth\Http\Controllers\Api\V1\PortalLogisticeAuthController::class, 'initiate'])->name('initiate');
    Route::post('/check-status', [\App\Domains\Auth\Http\Controllers\Api\V1\PortalLogisticeAuthController::class, 'checkStatus'])->name('check-status');
    Route::post('/sign', [\App\Domains\Auth\Http\Controllers\Api\V1\PortalLogisticeAuthController::class, 'sign'])->name('sign');
    Route::post('/register', [\App\Domains\Auth\Http\Controllers\Api\V1\PortalLogisticeAuthController::class, 'register'])->name('register');
    Route::get('/{id}', [\App\Domains\Zones\Http\Controllers\Admin\PortalLogisticeController::class, 'showplade'])->name('view');
});

Route::group(['prefix' => 'registration-activities', 'as' => 'registration-activities.'], function () {
    Route::get('/', [\App\Domains\Zones\Http\Controllers\Admin\RegistrationActivityController::class, 'index'])->name('index');
    Route::post('/filter', [\App\Domains\Zones\Http\Controllers\Admin\RegistrationActivityController::class, 'filter'])->name('filter');
    Route::get('/show/{id}', [\App\Domains\Zones\Http\Controllers\Admin\RegistrationActivityController::class, 'show'])->name('show');
    Route::get('/export/{type}', [\App\Domains\Zones\Http\Controllers\Admin\RegistrationActivityController::class, 'export'])->name('export');
});

Route::group(['prefix' => 'workers', 'as' => 'workers.'], function () {
    Route::get('/pending-requests', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'pending_requests'])->name('pending-requests');
    Route::get('/list', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'list'])->name('list');
    Route::get('update-application/{id}/{status}', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'update_application'])->name('application');
    Route::get('/deny-requests', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'deny_requests'])->name('deny-requests');
    Route::get('/{id}', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'showplade'])->name('view');
    Route::delete('/delete/{id}', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'destroyblade'])->name('delete');
    Route::get('work/create', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'create'])->name('create');
    Route::post('work/store', [\App\Domains\Zones\Http\Controllers\Api\V1\WorkerController::class, 'storeblade'])->name('store');
});
