<?php
require_once __DIR__ . '/bootstrap.php';

$userId = current_user()['id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $stmt = $pdo->prepare('SELECT * FROM about WHERE user_id = :uid LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $about = $stmt->fetch();
        echo json_encode(['data' => $about]);
        exit;
    }

    if ($method === 'POST') {
        $fields = [
            'title' => trim($_POST['title'] ?? ''),
            'headline' => trim($_POST['headline'] ?? ''),
            'bio' => trim($_POST['bio'] ?? ''),
            'photo_url' => trim($_POST['photo_url'] ?? ''),
            'hero_image_url' => trim($_POST['hero_image_url'] ?? ''),
            'cv_url' => trim($_POST['cv_url'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'contact_phone' => trim($_POST['contact_phone'] ?? ''),
        ];

        $stmt = $pdo->prepare('SELECT id FROM about WHERE user_id = :uid LIMIT 1');
        $stmt->execute(['uid' => $userId]);
        $existing = $stmt->fetch();

        $params = $fields;
        $params['user_id'] = $userId;

        if ($existing) {
            $pdo->prepare('UPDATE about SET title=:title, headline=:headline, bio=:bio, photo_url=:photo_url, hero_image_url=:hero_image_url, cv_url=:cv_url, contact_email=:contact_email, contact_phone=:contact_phone WHERE user_id=:user_id')->execute($params);
        } else {
            $pdo->prepare('INSERT INTO about (user_id, title, headline, bio, photo_url, hero_image_url, cv_url, contact_email, contact_phone) VALUES (:user_id, :title, :headline, :bio, :photo_url, :hero_image_url, :cv_url, :contact_email, :contact_phone)')
                ->execute($params);
        }

        echo json_encode(['status' => 'ok']);
        exit;
    }

    if ($method === 'DELETE') {
        $pdo->prepare('DELETE FROM about WHERE user_id = :uid')->execute(['uid' => $userId]);
        echo json_encode(['status' => 'deleted']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

