<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Tokyo');

ini_set('session.use_strict_mode', '1');
session_name('KIZUKISESSID');
session_set_cookie_params([
    'lifetime' => 0, // 通常のセッションはブラウザ終了まで。保持は別の安全なCookie
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

require_once __DIR__.'/helpers.php';
require_once __DIR__.'/db.php';
require_once __DIR__.'/feature_helpers.php';
header('Content-Security-Policy: frame-ancestors \'self\'');
restore_remember_login();
