<?php
declare(strict_types=1);

function clean_input(string $value): string
{
    return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($payload);
    exit;
}

function require_post_fields(array $fields): array
{
    $data = [];

    foreach ($fields as $field) {
        if (!isset($_POST[$field]) || trim((string) $_POST[$field]) === '') {
            json_response(['success' => false, 'message' => "$field is required"], 422);
        }

        $data[$field] = clean_input((string) $_POST[$field]);
    }

    return $data;
}

function strong_password(string $password): bool
{
    return strlen($password) >= 8
        && preg_match('/[A-Z]/', $password)
        && preg_match('/[0-9]/', $password)
        && preg_match('/[^A-Za-z0-9]/', $password);
}
