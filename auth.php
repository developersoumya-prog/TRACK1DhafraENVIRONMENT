<?php

if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => false, // Local HTTP only
        'samesite' => 'Lax',
        'path' => '/'
    ]);

    session_start();
}

function requireAdmin()
{
    if (empty($_SESSION['admin_id'])) {

        http_response_code(401);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode([
            'success' => false,
            'message' => 'Administrator authentication required.'
        ]);

        exit;
    }
}