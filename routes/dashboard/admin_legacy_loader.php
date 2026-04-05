<?php

Route::group(['namespace' => 'Admin', 'as' => 'admin.'], function () {

    Route::group(['middleware' => ['admin', 'current-module', 'localization']], function () {

        require base_path('routes/dashboard/admin_sections/with_addon_bridge.php');
    });
});
