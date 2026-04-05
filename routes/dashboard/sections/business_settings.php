<?php

        Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.'], function () {

            require base_path('routes/dashboard/sections/business_settings_subscription.php');

            require base_path('routes/dashboard/sections/business_settings_zone_module.php');
        });
