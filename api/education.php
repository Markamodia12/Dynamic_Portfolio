<?php
require_once __DIR__ . '/bootstrap.php';

$userId = current_user()['id'];
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $stmt = $pdo->prepare('SELECT * FROM education WHERE user_id = :uid ORDER BY created_at DESC');
        $stmt->execute(['uid' => $userId]);
        echo json_encode(['data' => $stmt->fetchAll()]);
        exit;
    }

    if ($method === 'POST') {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $school = trim($_POST['school'] ?? '');
        $degree = trim($_POST['degree'] ?? '');
        $year = trim($_POST['year'] ?? '');
        $certName = trim($_POST['certification_name'] ?? '');
        $issuer = trim($_POST['issuer'] ?? '');
        $summary = trim($_POST['summary'] ?? '');

        if ($school === '') {
            http_response_code(400);
            echo json_encode(['error' => 'School is required']);
            exit;
        }

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE education SET school=:school, degree=:degree, year=:year, certification_name=:certification_name, issuer=:issuer, summary=:summary WHERE id=:id AND user_id=:uid');
            $stmt->execute([
                'school' => $school,
                'degree' => $degree,
                'year' => $year,
                'certification_name' => $certName,
                'issuer' => $issuer,
                'summary' => $summary,
                'id' => $id,
                'uid' => $userId
            ]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO education (user_id, school, degree, year, certification_name, issuer, summary) VALUES (:uid, :school, :degree, :year, :certification_name, :issuer, :summary)');
            $stmt->execute([
                'uid' => $userId,
                'school' => $school,
                'degree' => $degree,
                'year' => $year,
                'certification_name' => $certName,
                'issuer' => $issuer,
                'summary' => $summary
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
        $stmt = $pdo->prepare('DELETE FROM education WHERE id=:id AND user_id=:uid');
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


