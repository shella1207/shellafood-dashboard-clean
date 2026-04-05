<?php

// Transitional bridge: keep loading legacy admin routes from the new dashboard route tree.
require base_path('routes/dashboard/admin_legacy_loader.php');
require base_path('routes/dashboard/routes.php');
