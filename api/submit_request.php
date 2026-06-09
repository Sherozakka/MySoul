<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не разрешён.']);
    exit;
}

// CSRF
$token = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Ошибка безопасности.']);
    exit;
}

$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$type  = in_array($_POST['request_type'] ?? '', ['consultation', 'free_course'], true)
       ? $_POST['request_type'] : 'consultation';

$errors = [];
if (!$name)                                      $errors['name']  = 'Введите имя.';
if (!$email)                                     $errors['email'] = 'Введите email.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Некорректный email.';
if (!$phone)                                     $errors['phone'] = 'Введите телефон.';
elseif (!preg_match('/^[\+\d\s\-\(\)]{7,20}$/', $phone)) $errors['phone'] = 'Некорректный номер телефона.';

if ($errors) {
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    $db   = getDB();
    $stmt = $db->prepare(
        "INSERT INTO landing_requests (name, email, phone, request_type) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$name, $email, $phone, $type]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка при сохранении. Попробуйте ещё раз.']);
}
