<?php
declare(strict_types=1);

define('DATA_DIR', __DIR__ . '/../data/');

function readJson(string $filename): array
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }

    $filepath = DATA_DIR . $filename;
    if (!file_exists($filepath)) {
        file_put_contents($filepath, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
        return [];
    }

    $content = file_get_contents($filepath);
    $data = json_decode($content ?: '[]', true);
    return is_array($data) ? $data : [];
}

function writeJson(string $filename, array $data): bool
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }

    $filepath = DATA_DIR . $filename;
    $json = json_encode(array_values($data), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($filepath, $json, LOCK_EX) !== false;
}

function getNextId(array $items): int
{
    if (empty($items)) {
        return 1;
    }
    $ids = array_column($items, 'id');
    return empty($ids) ? 1 : ((int) max($ids)) + 1;
}

function sendJson(array $payload, int $status = 200): void
{
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}