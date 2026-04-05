<?php

use App\Domains\Payments\Http\Controllers\Admin\Promotion\AdvertisementController;

        Route::group([ 'prefix' => 'advertisement', 'as' => 'advertisement.' ,'middleware' => ['module:advertisement']], function () {

            Route::get('/', [AdvertisementController::class,'index'])->name('index');
            Route::get('create/', [AdvertisementController::class,'create'])->name('create');
            Route::get('details/{advertisement}', [AdvertisementController::class,'show'])->name('show');
            Route::get('{advertisement}/edit', [AdvertisementController::class,'edit'])->name('edit');
            Route::post('store', [AdvertisementController::class,'store'])->name('store');
            Route::put('update/{advertisement}', [AdvertisementController::class,'update'])->name('update');
            Route::delete('delete/{id}', [AdvertisementController::class,'destroy'])->name('destroy');

            Route::get('/status', [AdvertisementController::class,'status'])->name('status');
            Route::get('/paidStatus', [AdvertisementController::class,'paidStatus'])->name('paidStatus');
            Route::get('/priority', [AdvertisementController::class,'priority'])->name('priority');
            Route::get('/requests', [AdvertisementController::class,'requestList'])->name('requestList');
            Route::get('/copy-advertisement/{advertisement}', [AdvertisementController::class,'copyAdd'])->name('copyAdd');
            Route::get('/updateDate/{advertisement}', [AdvertisementController::class,'updateDate'])->name('updateDate');
            Route::post('/copy-add-post/{advertisement}', [AdvertisementController::class,'copyAddPost'])->name('copyAddPost');

        });
