<?php
require_once __DIR__ . '/bootstrap.php';

$userId = current_user()['id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $stmt = $pdo->prepare('SELECT * FROM skills WHERE user_id = :uid ORDER BY created_at DESC');
        $stmt->execute(['uid' => $userId]);
        echo json_encode(['data' => $stmt->fetchAll()]);
        exit;
    }

    if ($method === 'POST') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = trim($_POST['name'] ?? '');
        $proficiency = (int)($_POST['proficiency'] ?? 0);
        $icon = trim($_POST['icon'] ?? '');

        if ($name === '' || $proficiency < 0 || $proficiency > 100) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid data']);
            exit;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE skills SET name=:name, proficiency=:proficiency, icon=:icon WHERE id=:id AND user_id=:uid');
            $stmt->execute(['name' => $name, 'proficiency' => $proficiency, 'icon' => $icon, 'id' => $id, 'uid' => $userId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO skills (user_id, name, proficiency, icon) VALUES (:uid, :name, :proficiency, :icon)');
            $stmt->execute(['uid' => $userId, 'name' => $name, 'proficiency' => $proficiency, 'icon' => $icon]);
        }

        echo json_encode(['status' => 'ok']);
        exit;
    }

    if ($method === 'DELETE') {
        parse_str(file_get_contents('php://input'), $params);
        $id = (int)($params['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing id']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM skills WHERE id=:id AND user_id=:uid');
        $stmt->execute(['id' => $id, 'uid' => $userId]);
        echo json_encode(['status' => 'deleted']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}


