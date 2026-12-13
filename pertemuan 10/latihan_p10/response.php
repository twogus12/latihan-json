<?php
header('Content-Type: application/json; charset=UTF-8');

function sendResponse(int $status, $data = null): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function readBody(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}
