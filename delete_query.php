<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
$isJsonRequest = str_contains($contentType, 'application/json') || str_contains($acceptHeader, 'application/json');

if (!is_logged_in()) {
    if ($isJsonRequest) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Login is required.']);
        exit;
    }
    header('Location: login.php?redirect=queries.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isJsonRequest) {
        http_response_code(405);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
        exit;
    }
    header('Location: queries.php');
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

$csrfToken = (string)($input['csrf_token'] ?? '');
if (!verify_csrf_token($csrfToken)) {
    if ($isJsonRequest) {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Invalid security token. Please refresh and try again.']);
        exit;
    }
    header('Location: queries.php');
    exit;
}

$id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id <= 0) {
    if ($isJsonRequest) {
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'error' => 'Invalid record ID.']);
        exit;
    }
    header('Location: queries.php');
    exit;
}

try {
    $deleted = delete_user_input_by_id($id);
    if (!$deleted) {
        if ($isJsonRequest) {
            http_response_code(404);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'error' => 'Record not found or already deleted.']);
            exit;
        }
        header('Location: queries.php');
        exit;
    }

    if ($isJsonRequest) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'id' => $id,
            'message' => 'Record #' . $id . ' deleted successfully.'
        ]);
        exit;
    }

    header('Location: queries.php');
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
