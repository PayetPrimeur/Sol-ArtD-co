<?php
declare(strict_types=1);
require __DIR__ . '/../../app/bootstrap.php';
admin_headers();

if (admin_row() === null) require APP_DIR . '/admin/setup.php';
elseif (is_logged_in())   require APP_DIR . '/admin/dashboard.php';
else                      require APP_DIR . '/admin/login.php';
