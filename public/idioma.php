<?php
require_once __DIR__ . '/../includes/init.php';

$newLang = $_GET['lang'] ?? 'es';
if (!is_string($newLang) || !in_array($newLang, ['es', 'en'], true)) {
    $newLang = 'es';
}

$_SESSION['lang'] = $newLang;
setcookie('lang', $newLang, [
    'expires' => time() + 60 * 60 * 24 * 365,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$lang = $newLang;
flash('info', 'flash.language_changed');

$redirect = safe_redirect_target($_GET['redirect'] ?? null, 'libros.php');
redirect($redirect);
