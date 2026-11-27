<?php
function obtenerLibros(PDO $pdo, string $q = '', int $categoriaId = 0, string $disponible = '', string $orden = ''): array {
    $sql = "SELECT l.*, c.nombre AS categoria_nombre
            FROM libros l
            INNER JOIN categorias c ON l.categoria_id = c.id
            WHERE 1=1";
    $params = [];

    if ($q !== '') {
        $sql .= " AND (l.titulo LIKE :q1 OR l.autor LIKE :q2 OR l.isbn LIKE :q3)";
        $params[':q1'] = $params[':q2'] = $params[':q3'] = "%$q%";
    }

    if ($categoriaId > 0) {
        $sql .= " AND l.categoria_id = :categoria_id";
        $params[':categoria_id'] = $categoriaId;
    }

    if ($disponible === '1' || $disponible === '0') {
        $sql .= " AND l.disponible = :disponible";
        $params[':disponible'] = (int)$disponible;
    }

    switch ($orden) {
        case 'anio_desc':
            $orderBy = 'l.anio_publicacion DESC, l.titulo ASC';
            break;
        case 'titulo_asc':
            $orderBy = 'l.titulo ASC';
            break;
        case 'paginas_desc':
            $orderBy = 'l.paginas DESC';
            break;
        default:
            $orderBy = 'l.id DESC';
            break;
    }

    $sql .= " ORDER BY " . $orderBy;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function obtenerCategorias(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id, nombre, descripcion FROM categorias ORDER BY nombre ASC");
    return $stmt->fetchAll();
}

function contarLibros(PDO $pdo): array {
    $stmt = $pdo->query("SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN disponible = 1 THEN 1 ELSE 0 END) AS disponibles,
        SUM(CASE WHEN disponible = 0 THEN 1 ELSE 0 END) AS prestados
        FROM libros");
    $res = $stmt->fetch();
    return [
        'total'       => (int)($res['total'] ?? 0),
        'disponibles' => (int)($res['disponibles'] ?? 0),
        'prestados'   => (int)($res['prestados'] ?? 0),
    ];
}

function validarDatosLibro(array $input): ?string {
    $requeridos = [
        'titulo'           => 'Título',
        'autor'            => 'Autor',
        'categoria_id'     => 'Categoría',
        'anio_publicacion' => 'Año de publicación',
        'isbn'             => 'ISBN',
        'editorial'        => 'Editorial',
        'sinopsis'         => 'Sinopsis'
    ];

    foreach ($requeridos as $campo => $etiqueta) {
        if (empty(trim((string)($input[$campo] ?? '')))) {
            return "El campo '$etiqueta' es obligatorio.";
        }
    }

    $anio = (int)$input['anio_publicacion'];
    if ($anio < 1450 || $anio > 2030) {
        return "El año de publicación debe estar entre 1450 y 2030.";
    }

    if ((int)$input['categoria_id'] <= 0) {
        return "Selecciona una categoría válida.";
    }

    return null;
}

function requerirSesion(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['usuario_id'])) {
        http_response_code(401);
        echo json_encode([
            'ok'    => false,
            'error' => 'Acceso denegado: debes iniciar sesión para realizar esta acción.'
        ]);
        exit;
    }
}