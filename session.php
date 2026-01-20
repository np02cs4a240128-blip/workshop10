<?php

ini_set('session.use_strict_mode', 1);

$lifetime = 0; 
$secure   = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'; 
$httponly = true;
$samesite = 'Lax';

session_set_cookie_params([
    'lifetime' => $lifetime,
    'path'     => '/',
    'domain'   => '',
    'secure'   => $secure,
    'httponly' => $httponly,
    'samesite' => $samesite,
]);

session_start();

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}