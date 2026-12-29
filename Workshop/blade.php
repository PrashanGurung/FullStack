<?php
require __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$blade = new BladeOne(__DIR__ . '/views', __DIR__ . '/cache', BladeOne::MODE_AUTO);

// The header needs these on every page
$blade->share('loggedIn', isset($_SESSION['user_id']));
$blade->share('username', $_SESSION['username'] ?? '');
