<?php

require base_path('routes/dashboard/admin_sections/pre_addon.php');

Route::get('addon/system-addons', function () {
    return to_route('admin.system-addon.index');
})->name('addon.index');

require base_path('routes/dashboard/admin_sections/post_addon.php');
