<?php
$pageTitle = $pageTitle ?? t('app.name');
$activePage = $activePage ?? '';
$flashMessages = get_flashes();

$flashMap = [
    'success' => ['class' => 'success', 'icon' => 'bi-check-circle-fill'],
    'danger' => ['class' => 'danger', 'icon' => 'bi-x-octagon-fill'],
    'error' => ['class' => 'danger', 'icon' => 'bi-x-octagon-fill'],
    'warning' => ['class' => 'warning', 'icon' => 'bi-exclamation-triangle-fill'],
    'info' => ['class' => 'info', 'icon' => 'bi-info-circle-fill'],
];
?>
<!doctype html>
<html lang="<?= e($lang) ?>" data-bs-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(t('app.description')) ?>">
    <title><?= e($pageTitle) ?> · <?= e(t('app.name')) ?></title>
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#main"><?= e(t('nav.skip')) ?></a>

<nav class="navbar navbar-expand-lg app-navbar sticky-top" aria-label="<?= e(t('nav.menu')) ?>">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-mark" aria-hidden="true"><i class="bi bi-book-half"></i></span>
            <span class="brand-text">
                <span class="brand-title"><?= e(t('app.name')) ?></span>
                <span class="brand-subtitle"><?= e(t('app.tagline')) ?></span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="<?= e(t('nav.menu')) ?>">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'books' ? 'active' : '' ?>" href="libros.php"
                       <?= $activePage === 'books' ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-collection me-1" aria-hidden="true"></i><?= e(t('nav.books')) ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'copies' ? 'active' : '' ?>" href="ejemplares.php"
                       <?= $activePage === 'copies' ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-layers me-1" aria-hidden="true"></i><?= e(t('nav.copies')) ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'about' ? 'active' : '' ?>" href="acerca.php"
                       <?= $activePage === 'about' ? 'aria-current="page"' : '' ?>>
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i><?= e(t('nav.about')) ?>
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 nav-tools">
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false" title="<?= e(t('nav.language')) ?>">
                        <i class="bi bi-translate me-1" aria-hidden="true"></i><?= e(strtoupper($lang)) ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li>
                            <a class="dropdown-item <?= $lang === 'es' ? 'active' : '' ?>"
                               href="idioma.php?lang=es&amp;redirect=<?= e(urlencode(current_url())) ?>">
                                <span class="fi fi-es me-1" aria-hidden="true">ES</span> Español
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= $lang === 'en' ? 'active' : '' ?>"
                               href="idioma.php?lang=en&amp;redirect=<?= e(urlencode(current_url())) ?>">
                                <span class="fi fi-en me-1" aria-hidden="true">EN</span> English
                            </a>
                        </li>
                    </ul>
                </div>

                <a class="btn btn-sm btn-outline-light theme-toggle"
                   href="tema.php?tema=<?= $theme === 'dark' ? 'light' : 'dark' ?>&amp;redirect=<?= e(urlencode(current_url())) ?>"
                   title="<?= e($theme === 'dark' ? t('nav.theme_light') : t('nav.theme_dark')) ?>"
                   aria-label="<?= e($theme === 'dark' ? t('nav.theme_light') : t('nav.theme_dark')) ?>">
                    <i class="bi <?= $theme === 'dark' ? 'bi-sun-fill' : 'bi-moon-stars-fill' ?>" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<main id="main">
    <?php if ($flashMessages !== []): ?>
        <div class="container pt-3">
            <?php foreach ($flashMessages as $flash):
                $type = $flash['type'] ?? 'info';
                $config = $flashMap[$type] ?? $flashMap['info'];
                $key = $flash['key'] ?? '';
                $params = $flash['params'] ?? [];
                ?>
                <div class="alert alert-<?= e($config['class']) ?> alert-dismissible fade show shadow-sm app-alert" role="alert">
                    <i class="bi <?= e($config['icon']) ?> me-1" aria-hidden="true"></i>
                    <?= e(t($key, is_array($params) ? $params : [])) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?= e(t('common.close')) ?>"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
