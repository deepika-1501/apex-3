<?php

require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';

redirect(current_user() ? 'dashboard.php' : 'login.php');
?>
