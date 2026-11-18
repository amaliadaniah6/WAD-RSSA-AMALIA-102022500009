<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

redirect(is_logged_in() ? '/dashboard/' : '/auth/login.php');
