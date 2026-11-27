<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/conexion.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    if ($method === 'GET' && $action === 'status') {
        echo json_encode([
            'ok'            => true,
            'autenticado'   => isset($_SESSION['usuario_id']),
            'usuario'       => $_SESSION['usuario'] ?? null,
            'nombre'        => $_SESSION['nombre'] ?? null,
            'rol'           => $_SESSION['rol'] ?? null,
            'ultimoUsuario' => $_COOKIE['ultimo_usuario'] ?? '',
            'vistaPreferida'=> $_COOKIE['vista_preferida'] ?? 'grid'
        ]);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;

    if ($method === 'POST' && $action === 'login') {
        $usuario = trim((string)($input['usuario'] ?? ''));
        $password = (string)($input['password'] ?? '');
        $recordar = !empty($input['recordar']);

        if ($usuario === '' || $password === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Ingresa usuario y contraseña.']);
            exit;
        }

        $stmt = $pdo->prepare("SELECT id, nombre, usuario, password_hash, rol FROM usuarios WHERE usuario = :usuario LIMIT 1");
        $stmt->execute([':usuario' => $usuario]);
        $userRow = $stmt->fetch();

        if (!$userRow || !password_verify($password, $userRow['password_hash'])) {
            http_response_code(401);
            echo json_encode(['ok' => false, 'error' => 'Usuario o contraseña incorrectos.']);
            exit;
        }

        $_SESSION['usuario_id'] = (int)$userRow['id'];
        $_SESSION['usuario']    = $userRow['usuario'];
        $_SESSION['nombre']     = $userRow['nombre'];
        $_SESSION['rol']        = $userRow['rol'];

        if ($recordar) {
            setcookie('ultimo_usuario', $userRow['usuario'], time() + (86400 * 30), '/');
        } else {
            setcookie('ultimo_usuario', '', time() - 3600, '/');
        }

        echo json_encode([
            'ok'      => true,
            'mensaje' => 'Sesión iniciada correctamente.',
            'nombre'  => $userRow['nombre'],
            'usuario' => $userRow['usuario'],
            'rol'     => $userRow['rol']
        ]);
        exit;
    }

    if ($method === 'POST' && $action === 'preferencia') {
        $vista = ($input['vista'] ?? 'grid') === 'lista' ? 'lista' : 'grid';
        setcookie('vista_preferida', $vista, time() + (86400 * 30), '/');
        echo json_encode(['ok' => true, 'vista' => $vista]);
        exit;
    }

    if ($method === 'POST' && $action === 'logout') {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        echo json_encode(['ok' => true, 'mensaje' => 'Sesión cerrada.']);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Acción no válida.']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Error de servidor: ' . $e->getMessage()]);
}