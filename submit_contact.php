<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$isJsonRequest = str_contains($contentType, 'application/json') || str_contains($acceptHeader, 'application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isJsonRequest) {
        http_response_code(405);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
        exit;
    }
    header('Location: index.php#contact');
    exit;
}

$input = $_POST;
if (str_contains($contentType, 'application/json')) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw ?: '', true);
    if (is_array($decoded)) {
        $input = $decoded;
    }
}

$name = trim((string)($input['fullName'] ?? $input['name'] ?? ''));
$email = trim((string)($input['email'] ?? ''));
$phone = trim((string)($input['phone'] ?? ''));
$inquiry = trim((string)($input['inquiryType'] ?? $input['inqariy'] ?? $input['inquiry'] ?? ''));
$message = trim((string)($input['message'] ?? $input['masg'] ?? ''));

$errors = [];
if (mb_strlen($name) < 2) {
    $errors[] = 'Name must be at least 2 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}
$digits = preg_replace('/\D+/', '', $phone);
if ($digits === null || strlen($digits) < 7 || strlen($digits) > 15) {
    $errors[] = 'Please provide a valid phone number (7-15 digits).';
}
if ($inquiry === '') {
    $errors[] = 'Please select an inquiry type.';
}
if (mb_strlen($message) < 5) {
    $errors[] = 'Message must be at least 5 characters.';
}

if ($errors !== []) {
    if ($isJsonRequest) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => $errors[0], 'errors' => $errors]);
        exit;
    }
    http_response_code(422);
    echo '<!DOCTYPE html><html lang="en" class="dark"><body style="background:#0B0B0E;color:#F5F2F0;font-family:sans-serif;padding:2rem;">';
    echo '<h2 style="color:#FF5449;">Submission Error</h2><p>' . htmlspecialchars($errors[0], ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a href="javascript:history.back()" style="color:#FFC640;">Go Back</a></p></body></html>';
    exit;
}

try {
    $conn = get_db_connection();
    $stmt = $conn->prepare('INSERT INTO `user_input` (`name`, `email`, `phone`, `inqariy`, `masg`) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssss', $name, $email, $phone, $inquiry, $message);
    $stmt->execute();
    $insertedId = $stmt->insert_id;
    $stmt->close();
    $conn->close();

    if ($isJsonRequest) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'id' => $insertedId,
            'message' => 'Saved to resturant_db.user_input successfully.'
        ]);
        exit;
    }

    echo '<!DOCTYPE html><html lang="en" class="dark"><body style="background:#0B0B0E;color:#F5F2F0;font-family:sans-serif;padding:2rem;">';
    echo '<h2 style="color:#FFC640;">Thank You! Your Details Are Registered</h2>';
    echo '<p>Record #' . (int)$insertedId . ' saved for ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '.</p>';
    echo '<p><a href="index.php#contact" style="color:#D92323;">Return to Website</a></p></body></html>';
} catch (Throwable $e) {
    if ($isJsonRequest) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        exit;
    }
    http_response_code(500);
    echo 'Database error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
}
