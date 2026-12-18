<?php

require_once 'db.php';

$name = 'Dhafra Administrator';
$email = 'admin@example.com';

// Temporary local development password.
// Change this before creating the account.
$password = 'Test@123!';

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $pdo->prepare(
    "INSERT INTO administrators
    (name, email, password_hash)
    VALUES (:name, :email, :password_hash)"
);

$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':password_hash' => $passwordHash
]);

echo 'Administrator created successfully.';