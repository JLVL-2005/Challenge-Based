<?php
/**
 * Configuración de ejemplo.
 *
 * Copia este archivo como config/config.local.php y ajusta los valores
 * de tu instalación. config.local.php está excluido por .gitignore.
 */

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'biblioteca_crud',
        'user' => 'biblioteca_app',
        'pass' => 'CAMBIA_ESTA_CLAVE',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name' => 'Biblioteca Académica',
        'per_page' => 10,
        'debug' => false,
    ],
];
