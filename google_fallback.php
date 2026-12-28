<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$googleConfigFile = __DIR__ . '/google_config.php';
$googleConfig = file_exists($googleConfigFile) ? (require $googleConfigFile) : [];
define('GOOGLE_CLIENT_ID', (string)($googleConfig['client_id'] ?? getenv('GOOGLE_CLIENT_ID') ?: ''));
define('GOOGLE_CLIENT_SECRET', (string)($googleConfig['client_secret'] ?? getenv('GOOGLE_CLIENT_SECRET') ?: ''));

/**
 * Build the exact OAuth callback URL for google_fallback.php.
 */
function google_redirect_uri(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ((int)($_SERVER['SERVER_PORT'] ?? 80) === 443);
    $scheme = $isHttps ? 'https' : 'http';
    $host = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
    $scriptPath = str_replace(' ', '%20', (string)($_SERVER['SCRIPT_NAME'] ?? '/google_fallback.php'));
    return $scheme . '://' . $host . $scriptPath;
}

/**
 * Redirect back to login.php or singup.php with a Google OAuth error message.
 */
function redirect_with_google_error(string $action, string $message): void
{
    $targetPage = ($action === 'signup') ? 'singup.php' : 'login.php';
    header('Location: ' . $targetPage . '?google_error=' . rawurlencode($message));
    exit;
}

/**
 * Execute an HTTP request using cURL and decode JSON response.
 *
 * @param array<string, string>|null $postFields
 * @param array<int, string> $headers
 * @return array<string, mixed>
 */
function google_http_json(string $url, ?array $postFields = null, array $headers = []): array
{
    $ch = curl_init($url);
    if ($ch === false) {
        throw new RuntimeException('Failed to initialize cURL.');
    }

    $options = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => $headers,
    ];

    if ($postFields !== null) {
        $options[CURLOPT_POST] = true;
        $options[CURLOPT_POSTFIELDS] = http_build_query($postFields);
    }

    curl_setopt_array($ch, $options);
    $response = curl_exec($ch);
    $curlErrNo = curl_errno($ch);
    $curlErr = curl_error($ch);

    // Retry once without peer verification if local XAMPP lacks a CA bundle.
    if ($response === false && $curlErrNo === CURLE_SSL_CACERT) {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        $response = curl_exec($ch);
        $curlErr = curl_error($ch);
    }

    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('Google OAuth request failed: ' . $curlErr);
    }

    $decoded = json_decode((string)$response, true);
    if (!is_array($decoded)) {
        throw new RuntimeException('Invalid JSON response from Google (HTTP ' . $httpCode . ').');
    }

    if ($httpCode >= 400 || isset($decoded['error'])) {
        $errMsg = (string)($decoded['error_description'] ?? $decoded['error'] ?? ('HTTP ' . $httpCode));
        throw new RuntimeException('Google OAuth error: ' . $errMsg);
    }

    return $decoded;
}

$action = (string)($_SESSION['google_oauth_action'] ?? $_GET['action'] ?? 'login');
if (!in_array($action, ['login', 'signup'], true)) {
    $action = 'login';
}

// Step 1: Initiate Google OAuth redirect when no authorization code is present.
if (!isset($_GET['code']) && !isset($_GET['error'])) {
    $redirect = (string)($_GET['redirect'] ?? 'queries.php');
    if (!in_array($redirect, ['queries.php', 'quires.php', 'index.php', 'form.php'], true)) {
        $redirect = 'queries.php';
    }

    $state = bin2hex(random_bytes(16));
    $_SESSION['google_oauth_state'] = $state;
    $_SESSION['google_oauth_action'] = $action;
    $_SESSION['google_oauth_redirect'] = $redirect;

    $params = [
        'client_id' => GOOGLE_CLIENT_ID,
        'redirect_uri' => google_redirect_uri(),
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'state' => $state,
        'access_type' => 'online',
        'prompt' => 'select_account',
    ];

    header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    exit;
}

// Step 2: Handle Google OAuth callback.
if (isset($_GET['error'])) {
    redirect_with_google_error($action, 'Google sign-in was cancelled or denied.');
}

$state = (string)($_GET['state'] ?? '');
$expectedState = (string)($_SESSION['google_oauth_state'] ?? '');
unset($_SESSION['google_oauth_state']);

if ($state === '' || $expectedState === '' || !hash_equals($expectedState, $state)) {
    redirect_with_google_error($action, 'Invalid OAuth state. Please try again.');
}

$code = (string)($_GET['code'] ?? '');
if ($code === '') {
    redirect_with_google_error($action, 'Missing Google authorization code.');
}

try {
    $tokenData = google_http_json('https://oauth2.googleapis.com/token', [
        'code' => $code,
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri' => google_redirect_uri(),
        'grant_type' => 'authorization_code',
    ]);

    $accessToken = (string)($tokenData['access_token'] ?? '');
    if ($accessToken === '') {
        throw new RuntimeException('Access token not returned by Google.');
    }

    $profile = google_http_json(
        'https://www.googleapis.com/oauth2/v2/userinfo',
        null,
        ['Authorization: Bearer ' . $accessToken]
    );

    $email = trim((string)($profile['email'] ?? ''));
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Google account did not return a valid email address.');
    }

    $firstName = trim((string)($profile['given_name'] ?? ''));
    $lastName = trim((string)($profile['family_name'] ?? ''));
    $fullName = trim((string)($profile['name'] ?? ''));
    if ($firstName === '' && $fullName !== '') {
        $parts = preg_split('/\s+/', $fullName, 2);
        $firstName = $parts[0] ?? 'Google';
        $lastName = $parts[1] ?? 'User';
    }
    if ($firstName === '') {
        $firstName = 'Google';
    }
    if ($lastName === '') {
        $lastName = 'User';
    }

    $existingUser = find_singup_user_by_email($email);
    if ($existingUser === null) {
        $userId = create_singup_user(
            $firstName,
            $lastName,
            '',
            $email,
            bin2hex(random_bytes(16))
        );
        $displayName = trim($firstName . ' ' . $lastName);
    } else {
        $userId = (int)$existingUser['id'];
        $displayName = trim((string)$existingUser['first_name'] . ' ' . (string)$existingUser['last_name']);
    }

    login_user($userId, $displayName !== '' ? $displayName : $email);

    $redirect = (string)($_SESSION['google_oauth_redirect'] ?? 'queries.php');
    unset($_SESSION['google_oauth_action'], $_SESSION['google_oauth_redirect']);
    if (!in_array($redirect, ['queries.php', 'quires.php', 'index.php', 'form.php'], true)) {
        $redirect = 'queries.php';
    }

    header('Location: ' . $redirect);
    exit;
} catch (Throwable $e) {
    redirect_with_google_error($action, $e->getMessage());
}
