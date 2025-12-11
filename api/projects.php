<?php
require_once __DIR__ . '/bootstrap.php';

$userId = current_user()['id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE user_id = :uid ORDER BY created_at DESC');
        $stmt->execute(['uid' => $userId]);
        echo json_encode(['data' => $stmt->fetchAll()]);
        exit;
    }

    if ($method === 'POST') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $tech = trim($_POST['tech_stack'] ?? '');
        $link = trim($_POST['link'] ?? '');
        $image = trim($_POST['image_url'] ?? '');

        if ($title === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Title is required']);
            exit;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE projects SET title=:title, description=:description, tech_stack=:tech_stack, link=:link, image_url=:image_url WHERE id=:id AND user_id=:uid');
            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'tech_stack' => $tech,
                'link' => $link,
                'image_url' => $image,
                'id' => $id,
                'uid' => $userId
            ]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO projects (user_id, title, description, tech_stack, link, image_url) VALUES (:uid, :title, :description, :tech_stack, :link, :image_url)');
            $stmt->execute([
                'uid' => $userId,
                'title' => $title,
                'description' => $description,
                'tech_stack' => $tech,
                'link' => $link,
                'image_url' => $image
            ]);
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
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id=:id AND user_id=:uid');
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


