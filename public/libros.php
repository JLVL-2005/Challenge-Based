<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$perPage = max(1, min(50, (int) ($config['app']['per_page'] ?? 10)));

$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$categoria = isset($_GET['categoria']) && is_string($_GET['categoria']) ? trim($_GET['categoria']) : '';
$idioma = isset($_GET['idioma']) && is_string($_GET['idioma']) ? trim($_GET['idioma']) : '';
$estado = isset($_GET['estado']) && is_string($_GET['estado']) ? trim($_GET['estado']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(titulo LIKE :q_titulo OR autor LIKE :q_autor OR isbn LIKE :q_isbn)';
    $like = '%' . $q . '%';
    $params[':q_titulo'] = $like;
    $params[':q_autor'] = $like;
    $params[':q_isbn'] = $like;
}

if ($categoria !== '') {
    $where[] = 'categoria = :categoria';
    $params[':categoria'] = $categoria;
}

if ($idioma !== '') {
    $where[] = 'idioma = :idioma';
    $params[':idioma'] = $idioma;
}

if ($estado !== '') {
    $where[] = 'estado = :estado';
    $params[':estado'] = $estado;
}

$whereSql = $where !== [] ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM libros' . $whereSql);
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$sql = 'SELECT * FROM libros' . $whereSql . ' ORDER BY titulo ASC, id_libro ASC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$libros = $stmt->fetchAll();

$copiesById = [];
if ($libros !== []) {
    $ids = array_map('intval', array_column($libros, 'id_libro'));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $copyStmt = $pdo->prepare(
        "SELECT id_libro, COUNT(*) AS total FROM ejemplares WHERE id_libro IN ($placeholders) GROUP BY id_libro"
    );
    $copyStmt->execute($ids);
    foreach ($copyStmt->fetchAll() as $row) {
        $copiesById[(int) $row['id_libro']] = (int) $row['total'];
    }
}

$stats = $pdo->query(
    "SELECT
        (SELECT COUNT(*) FROM libros) AS libros,
        (SELECT COUNT(*) FROM ejemplares) AS ejemplares,
        (SELECT COUNT(*) FROM libros WHERE estado = 'Disponible') AS disponibles,
        (SELECT COUNT(DISTINCT categoria) FROM libros) AS categorias"
)->fetch();

$categorias = $pdo->query('SELECT DISTINCT categoria FROM libros ORDER BY categoria ASC')->fetchAll(PDO::FETCH_COLUMN);
$idiomas = $pdo->query('SELECT DISTINCT idioma FROM libros ORDER BY idioma ASC')->fetchAll(PDO::FETCH_COLUMN);
$estados = allowed_estados();

$hasFilters = $q !== '' || $categoria !== '' || $idioma !== '' || $estado !== '';

$buildPageUrl = static function (int $pageNumber) use ($q, $categoria, $idioma, $estado): string {
    $query = [];
    if ($q !== '') {
        $query['q'] = $q;
    }
    if ($categoria !== '') {
        $query['categoria'] = $categoria;
    }
    if ($idioma !== '') {
        $query['idioma'] = $idioma;
    }
    if ($estado !== '') {
        $query['estado'] = $estado;
    }
    $query['page'] = $pageNumber;

    return 'libros.php?' . http_build_query($query);
};

$pageTitle = t('books.title');
$activePage = 'books';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <div class="page-header fade-up">
        <div>
            <div class="page-kicker"><i class="bi bi-collection" aria-hidden="true"></i><?= e(t('nav.books')) ?></div>
            <h1 class="page-title"><?= e(t('books.title')) ?></h1>
            <p class="page-subtitle"><?= e(t('books.subtitle')) ?></p>
        </div>
        <a class="btn btn-primary btn-lg" href="libro_form.php">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i><?= e(t('books.new')) ?>
        </a>
    </div>

    <div class="row g-3 mb-4 fade-up">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-book" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['libros'] ?></span>
                <span class="stat-label"><?= e(t('books.stats_total')) ?></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-layers" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['ejemplares'] ?></span>
                <span class="stat-label"><?= e(t('books.stats_copies')) ?></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['disponibles'] ?></span>
                <span class="stat-label"><?= e(t('books.stats_available')) ?></span>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <span class="stat-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
                <span class="stat-value"><?= (int) $stats['categorias'] ?></span>
                <span class="stat-label"><?= e(t('books.stats_categories')) ?></span>
            </div>
        </div>
    </div>

    <form class="filter-card mb-4 fade-up" method="get" action="libros.php" role="search">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-lg-4">
                <label class="form-label" for="q"><?= e(t('common.search')) ?></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
                           placeholder="<?= e(t('books.search_placeholder')) ?>">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label" for="categoria"><?= e(t('common.category')) ?></label>
                <select class="form-select" id="categoria" name="categoria">
                    <option value=""><?= e(t('books.filter_category')) ?></option>
                    <?php foreach ($categorias as $option): ?>
                        <option value="<?= e($option) ?>" <?= $categoria === $option ? 'selected' : '' ?>>
                            <?= e(td($option)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label" for="idioma"><?= e(t('common.language')) ?></label>
                <select class="form-select" id="idioma" name="idioma">
                    <option value=""><?= e(t('books.filter_language')) ?></option>
                    <?php foreach ($idiomas as $option): ?>
                        <option value="<?= e($option) ?>" <?= $idioma === $option ? 'selected' : '' ?>>
                            <?= e(td($option)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label class="form-label" for="estado"><?= e(t('common.status')) ?></label>
                <select class="form-select" id="estado" name="estado">
                    <option value=""><?= e(t('books.filter_status')) ?></option>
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
                <a class="btn btn-outline-secondary" href="libros.php" title="<?= e(t('common.clear')) ?>"
                   aria-label="<?= e(t('common.clear')) ?>">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </a>
            </div>
        </div>
        <div class="form-text mt-2">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i><?= e(t('books.filter_hint')) ?>
        </div>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="h5 mb-1"><?= e(t('books.table_title')) ?></h2>
            <p class="small text-secondary mb-0"><?= e(t('books.table_subtitle')) ?></p>
        </div>
        <span class="badge rounded-pill text-bg-secondary">
            <?= $total === 1 ? e(t('books.one_result')) : e(t('books.total_results', ['count' => $total])) ?>
        </span>
    </div>

    <?php if ($libros === []): ?>
        <div class="table-card fade-up">
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-search" aria-hidden="true"></i></div>
                <h2 class="h5"><?= e(t('books.empty')) ?></h2>
                <p class="text-secondary mb-3"><?= e(t('books.empty_hint')) ?></p>
                <a class="btn btn-outline-primary" href="libros.php">
                    <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i><?= e(t('books.clear_filters')) ?>
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="table-card fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="d-none d-sm-table-cell"><?= e(t('common.id')) ?></th>
                            <th scope="col"><?= e(t('common.title')) ?></th>
                            <th scope="col" class="d-none d-lg-table-cell"><?= e(t('common.category')) ?></th>
                            <th scope="col" class="d-none d-xl-table-cell"><?= e(t('common.year')) ?></th>
                            <th scope="col" class="d-none d-xl-table-cell"><?= e(t('common.isbn')) ?></th>
                            <th scope="col" class="d-none d-lg-table-cell"><?= e(t('common.location')) ?></th>
                            <th scope="col"><?= e(t('common.status')) ?></th>
                            <th scope="col" class="d-none d-md-table-cell"><?= e(t('common.copies')) ?></th>
                            <th scope="col" class="text-end"><?= e(t('common.actions')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($libros as $libro):
                            $bookId = (int) $libro['id_libro'];
                            $copyCount = $copiesById[$bookId] ?? 0;
                            $deleteMessage = $copyCount > 0
                                ? t('books.delete_copies_warning', ['count' => $copyCount])
                                : t('books.delete_no_copies');
                            ?>
                            <tr>
                                <td class="cell-muted d-none d-sm-table-cell">#<?= $bookId ?></td>
                                <td>
                                    <a class="book-title" href="libro_form.php?id=<?= $bookId ?>">
                                        <?= e($libro['titulo']) ?>
                                    </a>
                                    <span class="book-meta">
                                        <i class="bi bi-person me-1" aria-hidden="true"></i><?= e($libro['autor']) ?>
                                    </span>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge rounded-pill text-bg-light border"><?= e(td($libro['categoria'])) ?></span>
                                </td>
                                <td class="cell-muted d-none d-xl-table-cell"><?= (int) $libro['anio_publicacion'] ?></td>
                                <td class="d-none d-xl-table-cell">
                                    <span class="isbn-code"><?= e($libro['isbn']) ?></span>
                                </td>
                                <td class="cell-muted d-none d-lg-table-cell"><?= e($libro['ubicacion']) ?></td>
                                <td>
                                    <span class="badge badge-status text-bg-<?= e(badge_class($libro['estado'])) ?>">
                                        <?= e(td($libro['estado'])) ?>
                                    </span>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="copy-count">
                                        <i class="bi bi-layers" aria-hidden="true"></i>
                                        <?= $copyCount > 0
                                            ? e(t($copyCount === 1 ? 'books.copy_badge' : 'books.copies_badge', ['count' => $copyCount]))
                                            : e(t('books.no_copies_badge')) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="table-actions">
                                        <a class="btn btn-sm btn-outline-primary btn-icon"
                                           href="libro_form.php?id=<?= $bookId ?>"
                                           title="<?= e(t('books.edit_aria', ['titulo' => $libro['titulo']])) ?>"
                                           aria-label="<?= e(t('books.edit_aria', ['titulo' => $libro['titulo']])) ?>">
                                            <i class="bi bi-pencil" aria-hidden="true"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon"
                                                data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                data-delete-id="<?= $bookId ?>"
                                                data-delete-title="<?= e($libro['titulo']) ?>"
                                                data-delete-message="<?= e($deleteMessage) ?>"
                                                title="<?= e(t('books.delete_aria', ['titulo' => $libro['titulo']])) ?>"
                                                aria-label="<?= e(t('books.delete_aria', ['titulo' => $libro['titulo']])) ?>">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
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
                    <?= e(t('books.showing', ['from' => $from, 'to' => $to, 'total' => $total])) ?>
                </span>

                <?php if ($totalPages > 1): ?>
                    <nav aria-label="<?= e(t('books.table_title')) ?>">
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
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle text-danger me-2" aria-hidden="true"></i><?= e(t('books.delete_title')) ?>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= e(t('common.close')) ?>"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex gap-3">
                    <div class="modal-icon flex-shrink-0"><i class="bi bi-trash3" aria-hidden="true"></i></div>
                    <div>
                        <p class="mb-2"><?= e(t('books.delete_question')) ?></p>
                        <p class="fw-bold mb-2" id="deleteBookTitle"></p>
                        <p class="small text-danger mb-2" id="deleteBookMessage"></p>
                        <p class="small text-secondary mb-0"><?= e(t('books.delete_warning')) ?></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <?= e(t('common.cancel')) ?>
                </button>
                <form method="post" action="libro_eliminar.php" class="d-inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="deleteId" value="">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash3 me-1" aria-hidden="true"></i><?= e(t('books.delete_confirm')) ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
