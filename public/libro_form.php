<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
}
if (is_post() && isset($_POST['id']) && is_numeric($_POST['id'])) {
    $id = (int) $_POST['id'];
}

$isEdit = $id > 0;
$errors = [];

$libro = [
    'id_libro' => 0,
    'titulo' => '',
    'autor' => '',
    'editorial' => '',
    'anio_publicacion' => '',
    'isbn' => '',
    'categoria' => '',
    'idioma' => 'Español',
    'ubicacion' => '',
    'estado' => 'Disponible',
];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM libros WHERE id_libro = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $found = $stmt->fetch();

    if (!$found) {
        flash('warning', 'flash.book_not_found');
        redirect('libros.php');
    }

    $libro = $found;
}

if (is_post()) {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        flash('danger', 'flash.csrf');
        redirect($isEdit ? 'libro_form.php?id=' . $id : 'libro_form.php');
    }

    $input = [
        'titulo' => trim((string) ($_POST['titulo'] ?? '')),
        'autor' => trim((string) ($_POST['autor'] ?? '')),
        'editorial' => trim((string) ($_POST['editorial'] ?? '')),
        'anio_publicacion' => trim((string) ($_POST['anio_publicacion'] ?? '')),
        'isbn' => preg_replace('/\D+/', '', (string) ($_POST['isbn'] ?? '')),
        'categoria' => trim((string) ($_POST['categoria'] ?? '')),
        'idioma' => trim((string) ($_POST['idioma'] ?? '')),
        'ubicacion' => trim((string) ($_POST['ubicacion'] ?? '')),
        'estado' => trim((string) ($_POST['estado'] ?? '')),
    ];

    $errors = validate_libro($input, $pdo, $isEdit ? $id : null);

    if ($errors === []) {
        try {
            if ($isEdit) {
                $sql = 'UPDATE libros SET
                            titulo = :titulo,
                            autor = :autor,
                            editorial = :editorial,
                            anio_publicacion = :anio_publicacion,
                            isbn = :isbn,
                            categoria = :categoria,
                            idioma = :idioma,
                            ubicacion = :ubicacion,
                            estado = :estado
                        WHERE id_libro = :id';

                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':titulo', $input['titulo'], PDO::PARAM_STR);
                $stmt->bindValue(':autor', $input['autor'], PDO::PARAM_STR);
                $stmt->bindValue(':editorial', $input['editorial'], PDO::PARAM_STR);
                $stmt->bindValue(':anio_publicacion', (int) $input['anio_publicacion'], PDO::PARAM_INT);
                $stmt->bindValue(':isbn', $input['isbn'], PDO::PARAM_STR);
                $stmt->bindValue(':categoria', $input['categoria'], PDO::PARAM_STR);
                $stmt->bindValue(':idioma', $input['idioma'], PDO::PARAM_STR);
                $stmt->bindValue(':ubicacion', $input['ubicacion'], PDO::PARAM_STR);
                $stmt->bindValue(':estado', $input['estado'], PDO::PARAM_STR);
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                flash('success', 'flash.book_updated');
            } else {
                $sql = 'INSERT INTO libros
                            (titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado)
                        VALUES
                            (:titulo, :autor, :editorial, :anio_publicacion, :isbn, :categoria, :idioma, :ubicacion, :estado)';

                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':titulo', $input['titulo'], PDO::PARAM_STR);
                $stmt->bindValue(':autor', $input['autor'], PDO::PARAM_STR);
                $stmt->bindValue(':editorial', $input['editorial'], PDO::PARAM_STR);
                $stmt->bindValue(':anio_publicacion', (int) $input['anio_publicacion'], PDO::PARAM_INT);
                $stmt->bindValue(':isbn', $input['isbn'], PDO::PARAM_STR);
                $stmt->bindValue(':categoria', $input['categoria'], PDO::PARAM_STR);
                $stmt->bindValue(':idioma', $input['idioma'], PDO::PARAM_STR);
                $stmt->bindValue(':ubicacion', $input['ubicacion'], PDO::PARAM_STR);
                $stmt->bindValue(':estado', $input['estado'], PDO::PARAM_STR);
                $stmt->execute();

                flash('success', 'flash.book_created');
            }

            redirect('libros.php');
        } catch (PDOException $exception) {
            error_log('[biblioteca] Error al guardar libro: ' . $exception->getMessage());

            if ($exception->getCode() === '23000') {
                $errors['isbn'] = t('validation.isbn_unique');
            } else {
                $errors['general'] = t('flash.db_error');
            }
        }
    }

    $libro = array_merge($libro, $input);
}

$currentYear = (int) date('Y');
$pageTitle = $isEdit ? t('form.edit_title') : t('form.new_title');
$activePage = 'books';
require __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <div class="page-header fade-up">
        <div>
            <div class="page-kicker">
                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                <?= e($isEdit ? t('form.edit_title') : t('form.new_title')) ?>
            </div>
            <h1 class="page-title"><?= e($isEdit ? t('form.edit_title') : t('form.new_title')) ?></h1>
            <p class="page-subtitle"><?= e($isEdit ? t('form.subtitle_edit') : t('form.subtitle_new')) ?></p>
        </div>
        <a class="btn btn-outline-secondary" href="libros.php">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i><?= e(t('form.back_to_list')) ?>
        </a>
    </div>

    <?php if ($errors !== []): ?>
        <div class="alert alert-danger shadow-sm app-alert mb-4" role="alert">
            <div class="d-flex gap-2">
                <i class="bi bi-exclamation-octagon-fill fs-5" aria-hidden="true"></i>
                <div>
                    <strong><?= e(t('form.errors_title')) ?></strong>
                    <div class="small"><?= e(t('form.errors_help')) ?></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <form method="post" action="libro_form.php<?= $isEdit ? '?id=' . $id : '' ?>"
                  class="needs-validation" novalidate data-book-form autocomplete="off">
                <?= csrf_field() ?>
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                <?php endif; ?>

                <section class="form-section fade-up">
                    <h2 class="form-section-title">
                        <i class="bi bi-journal-text text-brand" aria-hidden="true"></i>
                        <?= e(t('form.section_book')) ?>
                    </h2>
                    <p class="form-section-help"><?= e(t('form.section_book_help')) ?></p>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="titulo"><?= e(t('common.title')) ?> *</label>
                            <input type="text" class="form-control <?= isset($errors['titulo']) ? 'is-invalid' : '' ?>"
                                   id="titulo" name="titulo" value="<?= e($libro['titulo']) ?>"
                                   minlength="2" maxlength="150" required
                                   aria-describedby="tituloHelp">
                            <div class="form-text" id="tituloHelp"><?= e(t('form.title_help')) ?></div>
                            <?php if (isset($errors['titulo'])): ?>
                                <div class="invalid-feedback"><?= e($errors['titulo']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="autor"><?= e(t('common.author')) ?> *</label>
                            <input type="text" class="form-control <?= isset($errors['autor']) ? 'is-invalid' : '' ?>"
                                   id="autor" name="autor" value="<?= e($libro['autor']) ?>"
                                   minlength="2" maxlength="120" required
                                   aria-describedby="autorHelp">
                            <div class="form-text" id="autorHelp"><?= e(t('form.author_help')) ?></div>
                            <?php if (isset($errors['autor'])): ?>
                                <div class="invalid-feedback"><?= e($errors['autor']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="editorial"><?= e(t('common.publisher')) ?> *</label>
                            <input type="text" class="form-control <?= isset($errors['editorial']) ? 'is-invalid' : '' ?>"
                                   id="editorial" name="editorial" value="<?= e($libro['editorial']) ?>"
                                   minlength="2" maxlength="100" required
                                   aria-describedby="editorialHelp">
                            <div class="form-text" id="editorialHelp"><?= e(t('form.publisher_help')) ?></div>
                            <?php if (isset($errors['editorial'])): ?>
                                <div class="invalid-feedback"><?= e($errors['editorial']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="anio_publicacion"><?= e(t('common.year')) ?> *</label>
                            <input type="number" class="form-control <?= isset($errors['anio_publicacion']) ? 'is-invalid' : '' ?>"
                                   id="anio_publicacion" name="anio_publicacion"
                                   value="<?= e($libro['anio_publicacion']) ?>"
                                   min="1450" max="<?= $currentYear ?>" step="1" required
                                   aria-describedby="anioHelp">
                            <div class="form-text" id="anioHelp"><?= e(t('form.year_help', ['year' => $currentYear])) ?></div>
                            <?php if (isset($errors['anio_publicacion'])): ?>
                                <div class="invalid-feedback"><?= e($errors['anio_publicacion']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label" for="isbn"><?= e(t('common.isbn')) ?> *</label>
                            <div class="input-group">
                                <input type="text" class="form-control <?= isset($errors['isbn']) ? 'is-invalid' : '' ?>"
                                       id="isbn" name="isbn" value="<?= e($libro['isbn']) ?>"
                                       inputmode="numeric" pattern="\d{13}" maxlength="13" required
                                       data-msg-format="<?= e(t('validation.isbn_format')) ?>"
                                       data-msg-checksum="<?= e(t('validation.isbn_checksum')) ?>"
                                       aria-describedby="isbnHelp">
                                <span class="input-group-text isbn-counter" id="isbnCounter"
                                      data-template="<?= e(t('form.isbn_counter', ['count' => '__COUNT__'])) ?>">
                                    <?= e(strlen((string) $libro['isbn'])) ?>/13
                                </span>
                            </div>
                            <div class="form-text" id="isbnHelp"><?= e(t('form.isbn_help')) ?></div>
                            <?php if (isset($errors['isbn'])): ?>
                                <div class="invalid-feedback d-block"><?= e($errors['isbn']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="categoria"><?= e(t('common.category')) ?> *</label>
                            <select class="form-select <?= isset($errors['categoria']) ? 'is-invalid' : '' ?>"
                                    id="categoria" name="categoria" required aria-describedby="categoriaHelp">
                                <option value=""><?= e(t('common.category')) ?>…</option>
                                <?php foreach (allowed_categories() as $option): ?>
                                    <option value="<?= e($option) ?>" <?= $libro['categoria'] === $option ? 'selected' : '' ?>>
                                        <?= e(td($option)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text" id="categoriaHelp"><?= e(t('form.category_help')) ?></div>
                            <?php if (isset($errors['categoria'])): ?>
                                <div class="invalid-feedback"><?= e($errors['categoria']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="idioma"><?= e(t('common.language')) ?> *</label>
                            <select class="form-select <?= isset($errors['idioma']) ? 'is-invalid' : '' ?>"
                                    id="idioma" name="idioma" required aria-describedby="idiomaHelp">
                                <?php foreach (allowed_idiomas() as $option): ?>
                                    <option value="<?= e($option) ?>" <?= $libro['idioma'] === $option ? 'selected' : '' ?>>
                                        <?= e(td($option)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text" id="idiomaHelp"><?= e(t('form.language_help')) ?></div>
                            <?php if (isset($errors['idioma'])): ?>
                                <div class="invalid-feedback"><?= e($errors['idioma']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <section class="form-section fade-up">
                    <h2 class="form-section-title">
                        <i class="bi bi-geo-alt text-brand" aria-hidden="true"></i>
                        <?= e(t('form.section_location')) ?>
                    </h2>
                    <p class="form-section-help"><?= e(t('form.section_location_help')) ?></p>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="ubicacion"><?= e(t('common.location')) ?> *</label>
                            <input type="text" class="form-control <?= isset($errors['ubicacion']) ? 'is-invalid' : '' ?>"
                                   id="ubicacion" name="ubicacion" value="<?= e($libro['ubicacion']) ?>"
                                   minlength="2" maxlength="60" required
                                   aria-describedby="ubicacionHelp">
                            <div class="form-text" id="ubicacionHelp"><?= e(t('form.location_help')) ?></div>
                            <?php if (isset($errors['ubicacion'])): ?>
                                <div class="invalid-feedback"><?= e($errors['ubicacion']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="estado"><?= e(t('common.status')) ?> *</label>
                            <select class="form-select <?= isset($errors['estado']) ? 'is-invalid' : '' ?>"
                                    id="estado" name="estado" required aria-describedby="estadoHelp">
                                <?php foreach (allowed_estados() as $option): ?>
                                    <option value="<?= e($option) ?>" <?= $libro['estado'] === $option ? 'selected' : '' ?>>
                                        <?= e(td($option)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text" id="estadoHelp"><?= e(t('form.status_help')) ?></div>
                            <?php if (isset($errors['estado'])): ?>
                                <div class="invalid-feedback"><?= e($errors['estado']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                <div class="form-actions">
                    <a class="btn btn-outline-secondary" href="libros.php">
                        <i class="bi bi-x-lg me-1" aria-hidden="true"></i><?= e(t('common.cancel_go_back')) ?>
                    </a>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
                        <?= e($isEdit ? t('form.save_edit') : t('form.save_new')) ?>
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <?php if ($isEdit): ?>
                <div class="app-card mb-4 fade-up">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 text-secondary small">
                            <i class="bi bi-hash" aria-hidden="true"></i>
                            <?= e(t('form.edit_note', ['id' => $id])) ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="app-card mb-4 fade-up">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-secondary mb-3"><?= e(t('form.preview')) ?></h2>
                    <div class="p-3 rounded-3 bg-surface border border-brand">
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <i class="bi bi-book text-brand fs-4" aria-hidden="true"></i>
                            <div>
                                <div class="fw-bold" id="previewTitle"
                                     data-empty="<?= e(t('form.preview_empty')) ?>">
                                    <?= e($libro['titulo'] !== '' ? $libro['titulo'] : t('form.preview_empty')) ?>
                                </div>
                                <div class="small text-secondary" id="previewAuthor"
                                     data-empty="<?= e(t('form.preview_author')) ?>">
                                    <?= e($libro['autor'] !== '' ? $libro['autor'] : t('form.preview_author')) ?>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="badge rounded-pill text-bg-light border" id="previewCategory">
                                <?= e($libro['categoria'] !== '' ? td($libro['categoria']) : t('form.preview_category')) ?>
                            </span>
                            <span class="badge rounded-pill text-bg-<?= e(badge_class($libro['estado'])) ?>" id="previewStatus">
                                <?= e(td($libro['estado'])) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-card fade-up">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-secondary mb-3">
                        <i class="bi bi-lightbulb me-1" aria-hidden="true"></i><?= e(t('form.tips_title')) ?>
                    </h2>
                    <ul class="small text-secondary mb-0 ps-3">
                        <li class="mb-2"><?= e(t('form.tip_isbn')) ?></li>
                        <li class="mb-2"><?= e(t('form.tip_status')) ?></li>
                        <li class="mb-2"><?= e(t('form.tip_copies')) ?></li>
                        <li><?= e(t('form.tip_required')) ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
