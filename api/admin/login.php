
<?php

require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../../auth.php';

header('Content-Type: application/json; charset=utf-8');

function respond($status, $message, $data = null)
{
    http_response_code($status);

    echo json_encode([
        'success' => $status >= 200 && $status < 300,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, 'Method not allowed.');
}

// JSON only
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) {
    respond(415, 'Content-Type must be application/json.');
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input) || json_last_error() !== JSON_ERROR_NONE) {
    respond(400, 'Invalid JSON request.');
}

$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !is_string($password) ||
    $password === '' ||
    strlen($password) > 1024) {

    respond(422, 'Please provide valid login credentials.');
}

try {

    $ipHash = hash(
        'sha256',
        $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    );

    // Check recent failed attempts
    $stmt = $pdo->prepare(
        "SELECT attempts, first_attempt
         FROM admin_login_attempts
         WHERE email = :email AND ip_hash = :ip_hash"
    );

    $stmt->execute([
        ':email' => $email,
        ':ip_hash' => $ipHash
    ]);

    $attempt = $stmt->fetch();

    if ($attempt) {

        $firstAttempt = strtotime($attempt['first_attempt']);

        if (time() - $firstAttempt < 900 &&
            (int) $attempt['attempts'] >= 5) {

            respond(429, 'Too many failed attempts. Try again later.');
        }

        // Reset expired attempt window
        if (time() - $firstAttempt >= 900) {

            $stmt = $pdo->prepare(
                "DELETE FROM admin_login_attempts
                 WHERE email = :email AND ip_hash = :ip_hash"
            );

            $stmt->execute([
                ':email' => $email,
                ':ip_hash' => $ipHash
            ]);
        }
    }

    // Find administrator
    $stmt = $pdo->prepare(
        "SELECT id, name, email, password_hash, is_active
         FROM administrators
         WHERE email = :email
         LIMIT 1"
    );

    $stmt->execute([':email' => $email]);

    $admin = $stmt->fetch();

    // Verify credentials
    if (!$admin ||
        !password_verify($password, $admin['password_hash']) ||
        !(int) $admin['is_active']) {

        if ($attempt && time() - strtotime($attempt['first_attempt']) < 900) {

            $stmt = $pdo->prepare(
                "UPDATE admin_login_attempts
                 SET attempts = attempts + 1
                 WHERE email = :email AND ip_hash = :ip_hash"
            );

            $stmt->execute([
                ':email' => $email,
                ':ip_hash' => $ipHash
            ]);

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO admin_login_attempts
                 (email, ip_hash, attempts, first_attempt)
                 VALUES (:email, :ip_hash, 1, NOW())
                 ON DUPLICATE KEY UPDATE
                    attempts = 1,
                    first_attempt = NOW()"
            );

            $stmt->execute([
                ':email' => $email,
                ':ip_hash' => $ipHash
            ]);
        }

        respond(401, 'Invalid email or password.');
    }

    // Successful login
    session_regenerate_id(true);

    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];

    // Clear failed attempts
    $stmt = $pdo->prepare(
        "DELETE FROM admin_login_attempts
         WHERE email = :email AND ip_hash = :ip_hash"
    );

    $stmt->execute([
        ':email' => $email,
        ':ip_hash' => $ipHash
    ]);

    respond(200, 'Login successful.', [
        'admin_id' => (int) $admin['id'],
        'name' => $admin['name']
    ]);

} catch (Throwable $e) {

    error_log('Admin login error: ' . $e->getMessage());

    respond(500, 'Unable to process login.');
}
