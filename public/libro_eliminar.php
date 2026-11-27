<?php
require_once __DIR__ . '/../includes/bootstrap.php';

if (!is_post()) {
    flash('danger', 'flash.method_not_allowed');
    redirect('libros.php');
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    flash('danger', 'flash.csrf');
    redirect('libros.php');
}

$id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    flash('danger', 'flash.invalid_id');
    redirect('libros.php');
}

$stmt = $pdo->prepare('SELECT titulo FROM libros WHERE id_libro = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$libro = $stmt->fetch();

if (!$libro) {
    flash('warning', 'flash.book_not_found');
    redirect('libros.php');
}

try {
    $pdo->beginTransaction();

    $deleteStmt = $pdo->prepare('DELETE FROM libros WHERE id_libro = :id');
    $deleteStmt->execute([':id' => $id]);

    $pdo->commit();

    flash('success', 'flash.book_deleted', ['titulo' => $libro['titulo']]);
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('[biblioteca] Error al eliminar libro: ' . $exception->getMessage());
    flash('danger', 'flash.db_error');
}

redirect('libros.php');
