<?php
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/Database.php';

try {
    $pdo = (new Database())->connect();
    $body = readBody();

    if (empty($body['username']) || empty($body['password'])) {
        sendResponse(400, ['error' => 'Username dan password wajib diisi']);
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$body['username']]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($body['password'], $user['password'])) {
        sendResponse(401, ['error' => 'Login gagal']);
    }

    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare(
        'INSERT INTO api_tokens (token, user_id, expired_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
    );
    $stmt->execute([$token, $user['id']]);

    sendResponse(200, ['token' => $token, 'berlaku' => '1 jam']);
} catch (PDOException $e) {
    sendResponse(500, ['error' => 'Terjadi kesalahan pada server']);
}
