<?php
require_once __DIR__ . '/cors.php';
header('Content-Type: application/json; charset=UTF-8');

function json_out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    require __DIR__ . '/connection.php';
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'OPTIONS') exit;

    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $q = $pdo->prepare('SELECT * FROM tareas WHERE id = ?');
            $q->execute([$_GET['id']]);
            json_out($q->fetch(PDO::FETCH_ASSOC));
        } else {
            $q = $pdo->query('SELECT * FROM tareas');
            json_out($q->fetchAll(PDO::FETCH_ASSOC));
        }
    }
    if ($method === 'POST') {
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        if ($titulo === '') json_out(['error' => 'El título es obligatorio'], 400);
        if (mb_strlen($descripcion) < 8) json_out(['error' => 'La descripción no puede ser menor a 8 caracteres'], 400);
        $ins = $pdo->prepare('INSERT INTO tareas (titulo, descripcion) VALUES (?, ?)');
        $ins->execute([$titulo, $descripcion]);
        json_out(['id' => $pdo->lastInsertId()], 201);
    }
    if ($method === 'DELETE') {
        if (!isset($_GET['id'])) json_out(['error' => 'ID is required for deletion'], 400);
        $del = $pdo->prepare('DELETE FROM tareas WHERE id = ?');
        $del->execute([$_GET['id']]);
        json_out(['deleted' => $del->rowCount()]);
    }
    json_out(['error' => 'Method not allowed'], 405);
} catch (Throwable $e) {
    json_out(['error' => 'Server error', 'detail' => $e->getMessage()], 500);
}
