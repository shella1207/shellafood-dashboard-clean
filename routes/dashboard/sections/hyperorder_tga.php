<?php

use App\Domains\Zones\Http\Controllers\Admin\HyperOrderController;
use App\Domains\Zones\Http\Controllers\Admin\TgaApi\TgaAppContactController;
use App\Domains\Zones\Http\Controllers\Admin\TgaApi\TgaDriverController;
use App\Domains\Zones\Http\Controllers\Admin\TgaApi\TgaLookUpController;
use App\Domains\Zones\Http\Controllers\Admin\TgaApi\TgaOrderController;
use App\Domains\Zones\Http\Controllers\Admin\TgaApi\TgaRequestLogController;

        Route::group(['prefix' => 'hyperorder', 'as' => 'hyperorder.'], function () {
            Route::get('index', [HyperOrderController::class, 'index'])->name('index');
            Route::get('view/{id}', [HyperOrderController::class, 'view'])->name('view');
        });

        Route::group(['prefix' => 'tga', 'as' => 'tga.'], function () {

            Route::get('log', [TgaRequestLogController::class, 'index'])->name('log');

            Route::group(['prefix' => 'lookup', 'as' => 'lookup.'], function () {
                Route::get('panel', [TgaLookUpController::class, 'lookupView'])->name('panel');
                Route::post('authorities', [TgaLookUpController::class, 'authoritiesLookUp'])->name('authorities');
                Route::post('cancellation-reasons', [TgaLookUpController::class, 'cancellationReasonsListLookUp'])->name('cancellation-reasons');
                Route::post('regions', [TgaLookUpController::class, 'regionsListLookUp'])->name('regions');
                Route::post('categories', [TgaLookUpController::class, 'categoriesListLookUp'])->name('categories');
                Route::post('identity-types', [TgaLookUpController::class, 'identityTypesListLookUp'])->name('identity-types');
                Route::post('payment-methods', [TgaLookUpController::class, 'paymentMethodsListLookUp'])->name('payment-methods');
                Route::post('car-types', [TgaLookUpController::class, 'carTypesListLookUp'])->name('car-types');
                Route::post('countries', [TgaLookUpController::class, 'countriesListLookUp'])->name('countries');
                Route::post('cities', [TgaLookUpController::class, 'citiesListLookUp'])->name('cities');
                Route::get('get-cities-by-region', [TgaLookUpController::class, 'getCitiesByRegionId'])->name('get-cities-by-region');
            });

            Route::group(['prefix' => 'app-contact', 'as' => 'app-contact.'], function () {
                Route::get('get', [TgaAppContactController::class, 'getAppContactView'])->name('get');
                Route::post('get', [TgaAppContactController::class, 'getAppContact'])->name('post');
                Route::get('set', [TgaAppContactController::class, 'setAppContactView'])->name('set');
                Route::post('set', [TgaAppContactController::class, 'setAppContact'])->name('set-post');
            });

            Route::group(['prefix' => 'driver', 'as' => 'driver.'], function () {
                Route::get('get', [TgaDriverController::class, 'getDriverView'])->name('get-driver');
                Route::post('get', [TgaDriverController::class, 'getDriver'])->name('get-driver-post');
                Route::post('get-job', [TgaDriverController::class, 'getDriverjob'])->name('get-driver-job');
                Route::get('create', [TgaDriverController::class, 'createDriverView'])->name('create-driver');
                Route::post('create', [TgaDriverController::class, 'createDriver'])->name('create-driver-post');
                Route::post('create-job', [TgaDriverController::class, 'createDriverJob'])->name('create-driver-job');
                Route::get('edit', [TgaDriverController::class, 'editDriverView'])->name('edit-driver');
                Route::post('edit', [TgaDriverController::class, 'editDriver'])->name('edit-driver-post');
                Route::get('edit-job', [TgaDriverController::class, 'editDriverJob'])->name('edit-driver-job');
                Route::get('deactivate', [TgaDriverController::class, 'deactivateDriverView'])->name('deactivate-driver');
                Route::post('deactivate', [TgaDriverController::class, 'deactivateDriver'])->name('deactivate-driver-post');
                Route::post('deactivate-job', [TgaDriverController::class, 'deactivateDriverJob'])->name('deactivate-driver-job');

            });

            Route::group(['prefix' => 'order', 'as' => 'order.'], function () {
                Route::get('get', [TgaOrderController::class, 'getOrderView'])->name('get-order');
                Route::post('get', [TgaOrderController::class, 'getOrder'])->name('get-order-post');
                Route::post('get-job', [TgaOrderController::class, 'getOrderJob'])->name('get-order-job');
                Route::get('create', [TgaOrderController::class, 'createOrderView'])->name('create-order');
                Route::post('create', [TgaOrderController::class, 'createOrder'])->name('create-order-post');
                Route::post('create', [TgaOrderController::class, 'createOrderJob'])->name('create-order-job');
                Route::get('accept', [TgaOrderController::class, 'acceptOrderView'])->name('accept-order');
                Route::post('accept', [TgaOrderController::class, 'acceptOrder'])->name('accept-order-post');
                Route::post('accept-job', [TgaOrderController::class, 'acceptOrderJob'])->name('accept-order-job');
                Route::get('reject', [TgaOrderController::class, 'rejectOrderView'])->name('reject-order');
                Route::post('reject', [TgaOrderController::class, 'rejectOrder'])->name('reject-order-post');
                Route::post('reject-job', [TgaOrderController::class, 'rejectOrderJob'])->name('reject-order-job');
                Route::get('execute', [TgaOrderController::class, 'executeOrderView'])->name('execute-order');
                Route::post('execute', [TgaOrderController::class, 'executeOrder'])->name('execute-order-post');
                Route::post('execute-job', [TgaOrderController::class, 'executeOrderJob'])->name('execute-order-job');
                Route::get('cancel', [TgaOrderController::class, 'cancelOrderView'])->name('cancel-order');
                Route::post('cancel', [TgaOrderController::class, 'cancelOrder'])->name('cancel-order-post');
                Route::post('cancel-job', [TgaOrderController::class, 'cancelOrderJob'])->name('cancel-order-job');
                Route::get('assign', [TgaOrderController::class, 'assignOrderView'])->name('assign-order');
                Route::post('assign', [TgaOrderController::class, 'assignOrder'])->name('assign-order-post');
                Route::post('assign-job', [TgaOrderController::class, 'assignOrderJob'])->name('assign-order-job');
                Route::get('edit-order-address', [TgaOrderController::class, 'editAddressView'])->name('edit-order-address');
                Route::post('edit-order-address', [TgaOrderController::class, 'editAddress'])->name('edit-order-address-post');
                Route::post('edit-order-address-job', [TgaOrderController::class, 'editAddressJob'])->name('edit-order-address-job');
            });
        });
