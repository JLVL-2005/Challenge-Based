<?php
/**
 * Inicialización común: sesión, idioma y tema.
 * No abre conexión a la base de datos.
 */

if (session_status() === PHP_SESSION_NONE) {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

$allowedLangs = ['es', 'en'];
$lang = $_SESSION['lang'] ?? $_COOKIE['lang'] ?? 'es';
if (!is_string($lang) || !in_array($lang, $allowedLangs, true)) {
    $lang = 'es';
}

$allowedThemes = ['light', 'dark'];
$theme = $_SESSION['theme'] ?? $_COOKIE['theme'] ?? 'light';
if (!is_string($theme) || !in_array($theme, $allowedThemes, true)) {
    $theme = 'light';
}

require_once __DIR__ . '/i18n.php';
require_once __DIR__ . '/functions.php';
