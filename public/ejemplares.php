<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$perPage = max(1, min(50, (int) ($config['app']['per_page'] ?? 10)));

$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$categoria = isset($_GET['categoria']) && is_string($_GET['categoria']) ? trim($_GET['categoria']) : '';
$estado = isset($_GET['estado']) && is_string($_GET['estado']) ? trim($_GET['estado']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(l.titulo LIKE :q_titulo OR l.autor LIKE :q_autor OR e.codigo_barras LIKE :q_codigo)';
    $like = '%' . $q . '%';
    $params[':q_titulo'] = $like;
    $params[':q_autor'] = $like;
    $params[':q_codigo'] = $like;
}

if ($categoria !== '') {
    $where[] = 'l.categoria = :categoria';
    $params[':categoria'] = $categoria;
}

if ($estado !== '') {
    $where[] = 'e.estado = :estado';
    $params[':estado'] = $estado;
}

$whereSql = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

$baseFrom = ' FROM libros AS l INNER JOIN ejemplares AS e ON e.id_libro = l.id_libro';

$countStmt = $pdo->prepare('SELECT COUNT(*)' . $baseFrom . $whereSql);
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            l.id_libro,
            l.titulo,
            l.autor,
            l.categoria,
            l.idioma,
            e.num_ejemplar,
            e.codigo_barras,
            e.fecha_adquisicion,
            e.estado AS estado_ejemplar,
            e.observaciones'
    . $baseFrom
    . $whereSql
    . ' ORDER BY l.titulo ASC, e.num_ejemplar ASC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$filas = $stmt->fetchAll();

$stats = $pdo->query(
    "SELECT
        (SELECT COUNT(DISTINCT l.id_libro) FROM libros AS l INNER JOIN ejemplares AS e ON e.id_libro = l.id_libro) AS libros,
        (SELECT COUNT(*) FROM ejemplares) AS ejemplares,
        (SELECT COUNT(*) FROM ejemplares WHERE estado = 'Disponible') AS disponibles"
)->fetch();

$categorias = $pdo->query('SELECT DISTINCT categoria FROM libros ORDER BY categoria ASC')->fetchAll(PDO::FETCH_COLUMN);
$estados = allowed_estados_ejemplar();

$sqlPreview = "SELECT\n"
    . "    l.id_libro, l.titulo, l.autor, l.categoria, l.idioma,\n"
    . "    e.num_ejemplar, e.codigo_barras, e.fecha_adquisicion,\n"
    . "    e.estado AS estado_ejemplar, e.observaciones\n"
    . "FROM libros AS l\n"
    . "INNER JOIN ejemplares AS e ON e.id_libro = l.id_libro";

if ($where !== []) {
    $sqlPreview .= "\nWHERE " . implode("\n  AND ", $where);
}

$sqlPreview .= "\nORDER BY l.titulo ASC, e.num_ejemplar ASC\nLIMIT :limit OFFSET :offset;";

$buildPageUrl = static function (int $pageNumber) use ($q, $categoria, $estado): string {
    $query = [];
    if ($q !== '') {
        $query['q'] = $q;
    }
    if ($categoria !== '') {
        $query['categoria'] = $categoria;
    }
    if ($estado !== '') {
        $query['estado'] = $estado;
    }
    $query['page'] = $pageNumber;

    return 'ejemplares.php?' . http_build_query($query);
};

$pageTitle = t('copies.title');
$activePage = 'copies';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <div class="page-header fade-up">
        <div>
            <div class="page-kicker"><i class="bi bi-layers" aria-hidden="true"></i><?= e(t('nav.copies')) ?></div>
            <h1 class="page-title"><?= e(t('copies.title')) ?></h1>
            <p class="page-subtitle"><?= e(t('copies.subtitle')) ?></p>
        </div>
        <a class="btn btn-outline-primary" href="libros.php">
            <i class="bi bi-collection me-1" aria-hidden="true"></i><?= e(t('form.back_to_list')) ?>
        </a>
    </div>

    <div class="row g-3 mb-4 fade-up">
        <div class="col-md-4">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['libros'] ?></span>
                <span class="stat-label"><?= e(t('copies.stats_books')) ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-layers" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['ejemplares'] ?></span>
                <span class="stat-label"><?= e(t('copies.stats_copies')) ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['disponibles'] ?></span>
                <span class="stat-label"><?= e(t('copies.stats_available')) ?></span>
            </div>
        </div>
    </div>

    <div class="app-card relation-card mb-4 fade-up">
        <div class="card-body d-flex flex-column flex-md-row gap-3 align-items-md-center">
            <div class="stat-icon mb-0 flex-shrink-0"><i class="bi bi-diagram-3" aria-hidden="true"></i></div>
            <div class="flex-grow-1">
                <h2 class="h6 mb-1"><?= e(t('copies.relation_title')) ?></h2>
                <p class="small text-secondary mb-0"><?= e(t('copies.relation_text')) ?></p>
            </div>
            <span class="badge rounded-pill text-bg-warning align-self-start align-self-md-center">
                <?= e(t('copies.relation_badge')) ?>
            </span>
        </div>
    </div>

    <form class="filter-card mb-4 fade-up" method="get" action="ejemplares.php" role="search">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-lg-5">
                <label class="form-label" for="q"><?= e(t('common.search')) ?></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                           placeholder="<?= e(t('copies.search_placeholder')) ?>">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <label class="form-label" for="categoria"><?= e(t('common.category')) ?></label>
                <select class="form-select" id="categoria" name="categoria">
                    <option value=""><?= e(t('copies.filter_category')) ?></option>
                    <?php foreach ($categorias as $option): ?>
                        <option value="<?= e($option) ?>" <?= $categoria === $option ? 'selected' : '' ?>>
                            <?= e(td($option)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label" for="estado"><?= e(t('common.status')) ?></label>
                <select class="form-select" id="estado" name="estado">
                    <option value=""><?= e(t('copies.filter_status')) ?></option>
                    <?php foreach ($estados as $option): ?>
                        <option value="<?= e($option) ?>" <?= $estado === $option ? 'selected' : '' ?>>
                            <?= e(td($option)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel me-1" aria-hidden="true"></i><?= e(t('common.filter')) ?>
                </button>
                <a class="btn btn-outline-secondary" href="ejemplares.php" title="<?= e(t('common.clear')) ?>"
                   aria-label="<?= e(t('common.clear')) ?>">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="form-text mt-2">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i><?= e(t('copies.filter_hint')) ?>
        </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1"><?= e(t('copies.table_title')) ?></h2>
            <p class="small text-secondary mb-0"><?= e(t('copies.table_subtitle')) ?></p>
        </div>
        <span class="badge rounded-pill text-bg-secondary">
            <?= $total === 1 ? e(t('books.one_result')) : e(t('books.total_results', ['count' => $total])) ?>
        </span>
    </div>

    <?php if ($filas === []): ?>
        <div class="table-card fade-up">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-layers" aria-hidden="true"></i></div>
                <h2 class="h5"><?= e(t('copies.empty')) ?></h2>
                <p class="text-secondary mb-3"><?= e(t('copies.empty_hint')) ?></p>
                <a class="btn btn-outline-primary" href="ejemplares.php">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i><?= e(t('common.clear')) ?>
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-card fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col"><?= e(t('copies.book')) ?></th>
                            <th scope="col" class="d-none d-lg-table-cell"><?= e(t('common.category')) ?></th>
                            <th scope="col"><?= e(t('copies.copy_number')) ?></th>
                            <th scope="col" class="d-none d-md-table-cell"><?= e(t('copies.copy_code')) ?></th>
                            <th scope="col" class="d-none d-xl-table-cell"><?= e(t('common.acquisition_date')) ?></th>
                            <th scope="col"><?= e(t('common.status')) ?></th>
                            <th scope="col" class="d-none d-xl-table-cell"><?= e(t('copies.notes')) ?></th>
                            <th scope="col" class="text-end"><?= e(t('common.actions')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filas as $fila): ?>
                            <tr>
                                <td>
                                    <a class="book-title" href="libro_form.php?id=<?= (int) $fila['id_libro'] ?>">
                                        <?= e($fila['titulo']) ?>
                                    </a>
                                    <span class="book-meta">
                                        <i class="bi bi-person me-1" aria-hidden="true"></i><?= e($fila['autor']) ?>
                                    </span>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge rounded-pill text-bg-light border"><?= e(td($fila['categoria'])) ?></span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill text-bg-secondary">
                                        #<?= (int) $fila['num_ejemplar'] ?>
                                    </span>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="isbn-code"><?= e($fila['codigo_barras']) ?></span>
                                </td>
                                <td class="cell-muted d-none d-xl-table-cell"><?= e(format_date($fila['fecha_adquisicion'])) ?></td>
                                <td>
                                    <span class="badge badge-status text-bg-<?= e(badge_class($fila['estado_ejemplar'])) ?>">
                                        <?= e(td($fila['estado_ejemplar'])) ?>
                                    </span>
                                </td>
                                <td class="cell-muted d-none d-xl-table-cell">
                                    <?= $fila['observaciones'] !== null && $fila['observaciones'] !== ''
                                        ? e($fila['observaciones'])
                                        : '—' ?>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary btn-icon"
                                       href="libro_form.php?id=<?= (int) $fila['id_libro'] ?>"
                                       title="<?= e(t('copies.view_book')) ?>"
                                       aria-label="<?= e(t('copies.view_book')) ?>">
                                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="app-pagination">
                <span class="small text-secondary">
                    <?php
                    $from = $total > 0 ? $offset + 1 : 0;
                    $to = min($offset + $perPage, $total);
                    ?>
                    <?= e(t('copies.showing', ['from' => $from, 'to' => $to, 'total' => $total])) ?>
                </span>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="<?= e(t('copies.table_title')) ?>">
                        <ul class="pagination pagination-sm">
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= e($buildPageUrl(max(1, $page - 1))) ?>" aria-label="<?= e(t('common.previous')) ?>">
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                </a>
                            </li>

                            <?php
                            $start = max(1, $page - 2);
                            $end = min($totalPages, $page + 2);
                            ?>
                            <?php if ($start > 1): ?>
                                <li class="page-item"><a class="page-link" href="<?= e($buildPageUrl(1)) ?>">1</a></li>
                                <?php if ($start > 2): ?>
                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php for ($p = $start; $p <= $end; $p++): ?>
                                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                                    <a class="page-link" href="<?= e($buildPageUrl($p)) ?>"
                                       <?= $p === $page ? 'aria-current="page"' : '' ?>><?= $p ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($end < $totalPages): ?>
                                <?php if ($end < $totalPages - 1): ?>
                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                <?php endif; ?>
                                <li class="page-item"><a class="page-link" href="<?= e($buildPageUrl($totalPages)) ?>"><?= $totalPages ?></a></li>
                            <?php endif; ?>

                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link" href="<?= e($buildPageUrl(min($totalPages, $page + 1))) ?>" aria-label="<?= e(t('common.next')) ?>">
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="app-card mt-4 fade-up">
        <div class="card-body">
            <details class="sql-details">
                <summary>
                    <i class="bi bi-code-slash me-1" aria-hidden="true"></i><?= e(t('copies.sql_title')) ?>
                </summary>
                <p class="small text-secondary mt-2 mb-2"><?= e(t('copies.sql_help')) ?></p>
                <pre class="sql-box"><?= e($sqlPreview) ?></pre>
                <p class="small text-secondary mb-0">
                    <i class="bi bi-shield-check me-1" aria-hidden="true"></i><?= e(t('copies.sql_note')) ?>
                </p>
            </details>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
