<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/includes/functions.php';
redirect(current_user() ? 'dashboard.php' : 'login.php');
