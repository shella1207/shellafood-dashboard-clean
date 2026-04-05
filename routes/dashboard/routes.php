<?php

use App\Enums\ViewPaths\Admin\Zone;
use Illuminate\Support\Facades\Route;
use App\Domains\Merchants\Http\Controllers\Admin\VendorController;
use App\Domains\Zones\Http\Controllers\Admin\Zone\ZoneController;

Route::group(['as' => 'admin.'], function () {

    Route::get(Zone::GET_COORDINATES[URI].'/{id}', [ZoneController::class, 'getCoordinates'])->name('zone.get-coordinates');
    Route::get(Zone::GET_ALL_ZONE_COORDINATES[URI].'/{id?}', [ZoneController::class, 'getAllZoneCoordinates'])->name('zone.zoneCoordinates');

    Route::group(['middleware' => ['admin', 'current-module']], function () {
        Route::get('store/get-store-ratings', [VendorController::class,'get_store_ratings'])->name('store.get-store-ratings');

        require base_path('routes/dashboard/sections/integrations.php');

        require base_path('routes/dashboard/sections/catalog.php');

        require base_path('routes/dashboard/sections/marketing.php');

        require base_path('routes/dashboard/sections/operations.php');
    });
});
