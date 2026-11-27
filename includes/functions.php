<?php
/**
 * Funciones compartidas: seguridad, validación, mensajes y utilidades.
 */

/**
 * Escapa una cadena para mostrarla en HTML y prevenir XSS.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirige y detiene la ejecución.
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Guarda un mensaje flash. El texto se traduce al mostrarlo, no al guardarlo.
 */
function flash(string $type, string $key, array $params = []): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $_SESSION['flashes'][] = [
        'type' => $type,
        'key' => $key,
        'params' => $params,
    ];
}

/**
 * Recupera y elimina los mensajes flash pendientes.
 */
function get_flashes(): array
{
    $flashes = $_SESSION['flashes'] ?? [];
    unset($_SESSION['flashes']);

    return is_array($flashes) ? $flashes : [];
}

/**
 * Devuelve el token CSRF de la sesión, generándolo si no existe.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Genera el campo oculto con el token CSRF.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verifica el token CSRF con comparación en tiempo constante.
 */
function verify_csrf(?string $token): bool
{
    return is_string($token)
        && $token !== ''
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Valida un destino de redirección para evitar open redirects.
 */
function safe_redirect_target(?string $target, string $fallback = 'libros.php'): string
{
    if (!is_string($target) || $target === '') {
        return $fallback;
    }

    $target = str_replace(["\r", "\n"], '', $target);

    if (strpos($target, '\\') !== false || strpos($target, '..') !== false) {
        return $fallback;
    }

    $startsWithSlash = $target[0] === '/';
    $startsWithPhp = preg_match('#^[a-z0-9_\-]+\.php#i', $target) === 1;

    if (!$startsWithSlash && !$startsWithPhp) {
        return $fallback;
    }

    if (strpos($target, '//') !== false) {
        return $fallback;
    }

    return $target;
}

/**
 * Devuelve la URL del recurso con un parámetro de versión para evitar caché.
 */
function asset(string $path): string
{
    $full = dirname(__DIR__) . '/public/' . ltrim($path, '/');
    $version = is_file($full) ? (string) filemtime($full) : '1';

    return $path . '?v=' . $version;
}

/**
 * URL actual, usada para volver a la misma página después de cambiar tema o idioma.
 */
function current_url(): string
{
    return $_SERVER['REQUEST_URI'] ?? 'libros.php';
}

/**
 * Indica si la petición actual es POST.
 */
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Longitud de texto compatible con UTF-8.
 */
function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/**
 * Categorías permitidas, alineadas con el ENUM/valores del script SQL.
 */
function allowed_categories(): array
{
    return ['Tecnología', 'Literatura', 'Ciencia', 'Historia', 'Matemáticas', 'Física', 'Arte', 'Economía', 'Lenguas', 'Educación'];
}

/**
 * Idiomas permitidos.
 */
function allowed_idiomas(): array
{
    return ['Español', 'Inglés', 'Francés', 'Portugués', 'Alemán'];
}

/**
 * Estados permitidos para un libro.
 */
function allowed_estados(): array
{
    return ['Disponible', 'Prestado', 'Reservado', 'En reparación'];
}

/**
 * Estados permitidos para un ejemplar.
 */
function allowed_estados_ejemplar(): array
{
    return ['Disponible', 'Prestado', 'Reservado', 'En reparación', 'Extraviado'];
}

/**
 * Valida el dígito verificador de un ISBN-13.
 */
function isbn13_valid(string $isbn): bool
{
    if (preg_match('/^\d{13}$/', $isbn) !== 1) {
        return false;
    }

    $suma = 0;
    for ($i = 0; $i < 12; $i++) {
        $suma += (int) $isbn[$i] * ($i % 2 === 0 ? 1 : 3);
    }

    $digito = (10 - ($suma % 10)) % 10;

    return $digito === (int) $isbn[12];
}

/**
 * Valida los datos de un libro y devuelve un arreglo de errores por campo.
 */
function validate_libro(array $data, PDO $pdo, ?int $excludeId = null): array
{
    $errors = [];
    $currentYear = (int) date('Y');

    $titulo = trim((string) ($data['titulo'] ?? ''));
    if ($titulo === '') {
        $errors['titulo'] = t('validation.required');
    } elseif (text_length($titulo) < 2) {
        $errors['titulo'] = t('validation.min', ['min' => 2]);
    } elseif (text_length($titulo) > 150) {
        $errors['titulo'] = t('validation.max', ['max' => 150]);
    }

    $autor = trim((string) ($data['autor'] ?? ''));
    if ($autor === '') {
        $errors['autor'] = t('validation.required');
    } elseif (text_length($autor) < 2) {
        $errors['autor'] = t('validation.min', ['min' => 2]);
    } elseif (text_length($autor) > 120) {
        $errors['autor'] = t('validation.max', ['max' => 120]);
    }

    $editorial = trim((string) ($data['editorial'] ?? ''));
    if ($editorial === '') {
        $errors['editorial'] = t('validation.required');
    } elseif (text_length($editorial) < 2) {
        $errors['editorial'] = t('validation.min', ['min' => 2]);
    } elseif (text_length($editorial) > 100) {
        $errors['editorial'] = t('validation.max', ['max' => 100]);
    }

    $anioRaw = trim((string) ($data['anio_publicacion'] ?? ''));
    if ($anioRaw === '') {
        $errors['anio_publicacion'] = t('validation.required');
    } elseif (preg_match('/^\d{1,4}$/', $anioRaw) !== 1) {
        $errors['anio_publicacion'] = t('validation.integer');
    } else {
        $anio = (int) $anioRaw;
        if ($anio < 1450 || $anio > $currentYear) {
            $errors['anio_publicacion'] = t('validation.year', ['year' => $currentYear]);
        }
    }

    $isbn = preg_replace('/\D+/', '', (string) ($data['isbn'] ?? ''));
    if ($isbn === '') {
        $errors['isbn'] = t('validation.required');
    } elseif (strlen($isbn) !== 13) {
        $errors['isbn'] = t('validation.isbn_format');
    } elseif (!isbn13_valid($isbn)) {
        $errors['isbn'] = t('validation.isbn_checksum');
    } else {
        $sql = 'SELECT COUNT(*) FROM libros WHERE isbn = :isbn';
        if ($excludeId !== null) {
            $sql .= ' AND id_libro <> :id';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':isbn', $isbn, PDO::PARAM_STR);
        if ($excludeId !== null) {
            $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        }
        $stmt->execute();

        if ((int) $stmt->fetchColumn() > 0) {
            $errors['isbn'] = t('validation.isbn_unique');
        }
    }

    $categoria = trim((string) ($data['categoria'] ?? ''));
    if (!in_array($categoria, allowed_categories(), true)) {
        $errors['categoria'] = t('validation.category');
    }

    $idioma = trim((string) ($data['idioma'] ?? ''));
    if (!in_array($idioma, allowed_idiomas(), true)) {
        $errors['idioma'] = t('validation.language');
    }

    $ubicacion = trim((string) ($data['ubicacion'] ?? ''));
    if ($ubicacion === '') {
        $errors['ubicacion'] = t('validation.required');
    } elseif (text_length($ubicacion) < 2) {
        $errors['ubicacion'] = t('validation.min', ['min' => 2]);
    } elseif (text_length($ubicacion) > 60) {
        $errors['ubicacion'] = t('validation.max', ['max' => 60]);
    }

    $estado = trim((string) ($data['estado'] ?? ''));
    if (!in_array($estado, allowed_estados(), true)) {
        $errors['estado'] = t('validation.status');
    }

    return $errors;
}

/**
 * Clase Bootstrap para el badge de un estado.
 */
function badge_class(string $estado): string
{
    switch ($estado) {
        case 'Disponible':
            return 'success';
        case 'Prestado':
            return 'warning';
        case 'Reservado':
            return 'info';
        case 'En reparación':
            return 'secondary';
        case 'Extraviado':
            return 'danger';
        default:
            return 'secondary';
    }
}

/**
 * Formatea una fecha para mostrarla según el idioma activo.
 */
function format_date(?string $date): string
{
    global $lang;

    if ($date === null || $date === '') {
        return t('common.unknown');
    }

    $timestamp = strtotime($date);
    if ($timestamp === false) {
        return $date;
    }

    return date(($lang ?? 'es') === 'en' ? 'm/d/Y' : 'd/m/Y', $timestamp);
}

/**
 * Devuelve la URL actual con un parámetro reemplazado, conservando los demás.
 */
function url_with(array $overrides = [], ?string $base = null): string
{
    $base = $base ?? current_url();
    $parts = parse_url($base);
    $path = $parts['path'] ?? 'libros.php';

    $query = [];
    if (isset($parts['query'])) {
        parse_str($parts['query'], $query);
    }

    foreach ($overrides as $key => $value) {
        if ($value === null || $value === '') {
            unset($query[$key]);
        } else {
            $query[$key] = $value;
        }
    }

    return $path . ($query !== [] ? '?' . http_build_query($query) : '');
}
