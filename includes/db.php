<?php
/**
 * Conexión PDO a MySQL/MariaDB.
 *
 * La configuración real vive en config/config.local.php, fuera de public/.
 * Si no existe, se usa config.example.php y se muestra un error amigable.
 */

$configPath = dirname(__DIR__) . '/config/config.local.php';
if (!is_file($configPath)) {
    $configPath = dirname(__DIR__) . '/config/config.example.php';
}

$config = require $configPath;
$dbConfig = $config['db'] ?? [];
$appConfig = $config['app'] ?? [];
$debug = !empty($appConfig['debug']);

$pdo = null;

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $dbConfig['host'] ?? '127.0.0.1',
        (int) ($dbConfig['port'] ?? 3306),
        $dbConfig['name'] ?? 'biblioteca_crud',
        $dbConfig['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO(
        $dsn,
        $dbConfig['user'] ?? '',
        $dbConfig['pass'] ?? '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('[biblioteca] Error de conexión: ' . $exception->getMessage());

    http_response_code(500);
    $pageTitle = t('error.title');
    $activePage = '';

    require __DIR__ . '/header.php';
    ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="display-4 text-danger mb-3">
                            <i class="bi bi-database-exclamation" aria-hidden="true"></i>
                        </div>
                        <h1 class="h3 mb-3"><?= e(t('error.title')) ?></h1>
                        <p class="text-secondary mb-4"><?= e(t('error.message')) ?></p>

                        <div class="alert alert-warning text-start" role="alert">
                            <p class="mb-2"><i class="bi bi-gear me-1" aria-hidden="true"></i><?= e(t('error.config')) ?></p>
                            <p class="mb-0"><i class="bi bi-database-add me-1" aria-hidden="true"></i><?= e(t('error.import')) ?></p>
                        </div>

                        <?php if ($debug): ?>
                            <pre class="sql-box text-start small mb-3"><?= e($exception->getMessage()) ?></pre>
                        <?php endif; ?>

                        <p class="small text-secondary mb-0"><?= e(t('error.contact')) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}
