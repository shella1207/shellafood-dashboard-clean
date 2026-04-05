<?php

        Route::group(['prefix' => 'users', 'as' => 'users.'], function () {
            require base_path('routes/dashboard/sections/users_staff_admin.php');

            require base_path('routes/dashboard/sections/users_customer_cashback.php');

            require base_path('routes/dashboard/sections/users_delivery_man.php');
        });
