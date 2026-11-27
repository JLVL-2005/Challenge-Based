<?php
require_once __DIR__ . '/../includes/init.php';

$theme = $_GET['tema'] ?? 'light';
if (!is_string($theme) || !in_array($theme, ['light', 'dark'], true)) {
    $theme = 'light';
}

$_SESSION['theme'] = $theme;
setcookie('theme', $theme, [
    'expires' => time() + 60 * 60 * 24 * 365,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax',
]);

flash('info', 'flash.theme_changed');

$redirect = safe_redirect_target($_GET['redirect'] ?? null, 'libros.php');
redirect($redirect);
