<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';
require_once __DIR__ . '/../config/funciones.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $q           = trim($_GET['q'] ?? '');
        $categoriaId = (int)($_GET['categoria_id'] ?? 0);
        $disponible  = $_GET['disponible'] ?? '';
        $orden       = $_GET['orden'] ?? '';

        $libros     = obtenerLibros($pdo, $q, $categoriaId, $disponible, $orden);
        $categorias = obtenerCategorias($pdo);
        $stats      = contarLibros($pdo);

        if (($_GET['formato'] ?? '') === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="catalogo_libros_um.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "ï»¿");
            fputcsv($out, ['ID', 'Título', 'Autor', 'Categoría', 'Año', 'ISBN', 'Editorial', 'Páginas', 'Estado']);
            foreach ($libros as $l) {
                fputcsv($out, [
                    $l['id'],
                    $l['titulo'],
                    $l['autor'],
                    $l['categoria_nombre'],
                    $l['anio_publicacion'],
                    $l['isbn'],
                    $l['editorial'],
                    $l['paginas'],
                    $l['disponible'] ? 'Disponible en sala' : 'Prestado'
                ]);
            }
            fclose($out);
            exit;
        }

        echo json_encode([
            'ok'         => true,
            'total'      => count($libros),
            'stats'      => $stats,
            'categorias' => $categorias,
            'data'       => $libros
        ]);
        exit;
    }

    requerirSesion();

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if ($method === 'POST') {
        $error = validarDatosLibro($input);
        if ($error !== null) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => $error]);
            exit;
        }

        $dup = $pdo->prepare("SELECT id FROM libros WHERE isbn = :isbn");
        $dup->execute([':isbn' => trim($input['isbn'])]);
        if ($dup->fetch()) {
            http_response_code(409);
            echo json_encode(['ok' => false, 'error' => 'Ya existe un libro registrado con ese ISBN.']);
            exit;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO libros (titulo, autor, categoria_id, anio_publicacion, isbn, editorial, paginas, sinopsis, disponible)
             VALUES (:titulo, :autor, :categoria_id, :anio, :isbn, :editorial, :paginas, :sinopsis, 1)"
        );
        $stmt->execute([
            ':titulo'       => trim($input['titulo']),
            ':autor'        => trim($input['autor']),
            ':categoria_id' => (int)$input['categoria_id'],
            ':anio'         => (int)$input['anio_publicacion'],
            ':isbn'         => trim($input['isbn']),
            ':editorial'    => trim($input['editorial']),
            ':paginas'      => max(1, (int)($input['paginas'] ?? 100)),
            ':sinopsis'     => trim($input['sinopsis']),
        ]);

        http_response_code(201);
        echo json_encode([
            'ok'      => true,
            'id'      => $pdo->lastInsertId(),
            'mensaje' => 'Libro registrado exitosamente.'
        ]);
        exit;
    }

    if ($method === 'PUT') {
        $id = (int)($input['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'ID de libro inválido.']);
            exit;
        }

        $accion = $input['accion'] ?? 'toggle';

        if ($accion === 'editar') {
            $error = validarDatosLibro($input);
            if ($error !== null) {
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => $error]);
                exit;
            }

            $dup = $pdo->prepare("SELECT id FROM libros WHERE isbn = :isbn AND id != :id");
            $dup->execute([':isbn' => trim($input['isbn']), ':id' => $id]);
            if ($dup->fetch()) {
                http_response_code(409);
                echo json_encode(['ok' => false, 'error' => 'Otro libro ya tiene registrado ese ISBN.']);
                exit;
            }

            $stmt = $pdo->prepare(
                "UPDATE libros
                 SET titulo = :titulo,
                     autor = :autor,
                     categoria_id = :categoria_id,
                     anio_publicacion = :anio,
                     isbn = :isbn,
                     editorial = :editorial,
                     paginas = :paginas,
                     sinopsis = :sinopsis,
                     disponible = :disponible
                 WHERE id = :id"
            );
            $stmt->execute([
                ':titulo'       => trim($input['titulo']),
                ':autor'        => trim($input['autor']),
                ':categoria_id' => (int)$input['categoria_id'],
                ':anio'         => (int)$input['anio_publicacion'],
                ':isbn'         => trim($input['isbn']),
                ':editorial'    => trim($input['editorial']),
                ':paginas'      => max(1, (int)($input['paginas'] ?? 100)),
                ':sinopsis'     => trim($input['sinopsis']),
                ':disponible'   => isset($input['disponible']) ? (int)$input['disponible'] : 1,
                ':id'           => $id
            ]);

            echo json_encode(['ok' => true, 'mensaje' => 'Libro actualizado correctamente.']);
            exit;
        } else {
            $stmt = $pdo->prepare("UPDATE libros SET disponible = NOT disponible WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(['ok' => true, 'mensaje' => 'Disponibilidad actualizada.']);
            exit;
        }
    }

    if ($method === 'DELETE') {
        $id = (int)($_GET['id'] ?? ($input['id'] ?? 0));
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'ID inválido.']);
            exit;
        }
        $stmt = $pdo->prepare("DELETE FROM libros WHERE id = :id");
        $stmt->execute([':id' => $id]);
        echo json_encode(['ok' => true, 'mensaje' => 'Libro eliminado del catálogo.']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método HTTP no permitido.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error en base de datos: ' . $e->getMessage()]);
}