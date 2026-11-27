<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = t('about.title');
$activePage = 'about';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <section class="hero fade-up mb-4">
        <span class="hero-icon"><i class="bi bi-book-half" aria-hidden="true"></i></span>
        <div class="page-kicker text-warning"><?= e(t('about.academic')) ?></div>
        <h1 class="display-5 fw-bold mb-2"><?= e(t('about.title')) ?></h1>
        <p class="lead mb-3"><?= e(t('about.subtitle')) ?></p>
        <p class="mb-0 text-white-50"><?= e(t('about.intro')) ?></p>
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="app-card mb-4 fade-up">
                <div class="card-body">
                    <h2 class="h4 mb-3">
                        <i class="bi bi-check2-square text-brand me-1" aria-hidden="true"></i>
                        <?= e(t('about.features_title')) ?>
                    </h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col"><?= e(t('about.requirement')) ?></th>
                                    <th scope="col"><?= e(t('about.implementation')) ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $requirements = [
                                    ['about.req_crud', 'about.impl_crud'],
                                    ['about.req_search', 'about.impl_search'],
                                    ['about.req_pagination', 'about.impl_pagination'],
                                    ['about.req_form', 'about.impl_form'],
                                    ['about.req_join', 'about.impl_join'],
                                    ['about.req_weak', 'about.impl_weak'],
                                    ['about.req_theme', 'about.impl_theme'],
                                    ['about.req_lang', 'about.impl_lang'],
                                    ['about.req_security', 'about.impl_security'],
                                ];
                                foreach ($requirements as [$reqKey, $implKey]): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e(t($reqKey)) ?></td>
                                        <td class="text-secondary"><?= e(t($implKey)) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="app-card mb-4 fade-up">
                <div class="card-body">
                    <h2 class="h4 mb-3">
                        <i class="bi bi-shield-check text-brand me-1" aria-hidden="true"></i>
                        <?= e(t('about.security_title')) ?>
                    </h2>
                    <ul class="list-unstyled row g-2 mb-0">
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <li class="col-md-6 d-flex gap-2">
                                <i class="bi bi-check-circle-fill text-success mt-1" aria-hidden="true"></i>
                                <span class="text-secondary small"><?= e(t('about.security_' . $i)) ?></span>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>

            <div class="app-card fade-up">
                <div class="card-body">
                    <h2 class="h4 mb-3">
                        <i class="bi bi-diagram-3 text-brand me-1" aria-hidden="true"></i>
                        <?= e(t('about.model_title')) ?>
                    </h2>
                    <p class="text-secondary"><?= e(t('about.model_text')) ?></p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-surface border border-brand h-100">
                                <div class="small text-uppercase text-secondary fw-bold mb-1"><?= e(t('common.book')) ?></div>
                                <div class="fw-bold">libros</div>
                                <div class="small text-secondary mt-1">
                                    id_libro (PK), titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-3 bg-surface border border-brand h-100">
                                <div class="small text-uppercase text-secondary fw-bold mb-1"><?= e(t('common.copy')) ?></div>
                                <div class="fw-bold">ejemplares</div>
                                <div class="small text-secondary mt-1">
                                    (id_libro, num_ejemplar) (PK), codigo_barras, fecha_adquisicion, estado, observaciones
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="app-card mb-4 fade-up">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-secondary mb-3"><?= e(t('about.stack_title')) ?></h2>
                    <div class="d-flex flex-wrap gap-2">
                        <?php
                        $techs = [
                            ['about.tech_html', 'bi-filetype-html'],
                            ['about.tech_bootstrap', 'bi-bootstrap'],
                            ['about.tech_php', 'bi-filetype-php'],
                            ['about.tech_js', 'bi-filetype-js'],
                            ['about.tech_mysql', 'bi-database'],
                            ['about.tech_apache', 'bi-server'],
                        ];
                        foreach ($techs as [$key, $icon]): ?>
                            <span class="badge rounded-pill text-bg-light border py-2 px-3">
                                <i class="bi <?= e($icon) ?> me-1 text-brand" aria-hidden="true"></i><?= e(t($key)) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="app-card mb-4 fade-up">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-secondary mb-3"><?= e(t('about.docs_title')) ?></h2>
                    <div class="d-grid gap-2">
                        <a class="btn btn-outline-primary text-start" target="_blank" rel="noopener"
                           href="https://github.com/JLVL-2005/Challenge-Based/blob/main/docs/PROMPT.md">
                            <i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i><?= e(t('about.prompt')) ?>
                        </a>
                        <a class="btn btn-outline-primary text-start" target="_blank" rel="noopener"
                           href="https://github.com/JLVL-2005/Challenge-Based/blob/main/docs/MODELO_ER.md">
                            <i class="bi bi-diagram-3 me-1" aria-hidden="true"></i><?= e(t('about.er')) ?>
                        </a>
                        <a class="btn btn-outline-dark text-start" target="_blank" rel="noopener"
                           href="https://github.com/JLVL-2005/Challenge-Based">
                            <i class="bi bi-github me-1" aria-hidden="true"></i><?= e(t('about.repo')) ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="app-card fade-up">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-secondary mb-3"><?= e(t('about.author')) ?></h2>
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon mb-0"><i class="bi bi-person-badge" aria-hidden="true"></i></span>
                        <div>
                            <div class="fw-bold"><?= e(t('about.author_name')) ?></div>
                            <div class="small text-secondary"><?= e(t('about.academic_text')) ?></div>
                        </div>
                    </div>
                    <hr>
                    <p class="small text-secondary mb-0"><?= e(t('about.footer_note')) ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
