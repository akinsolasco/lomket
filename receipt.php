<?php
require __DIR__ . '/app/helpers.php';

require_admin();

$id = strtoupper(trim((string) ($_GET['id'] ?? '')));
$record = $id !== '' ? find_enrollment($id) : null;

if (!$record || empty($record['receipt_file'])) {
    http_response_code(404);
    echo 'Receipt not found.';
    exit;
}

$file = storage_path('receipts' . DIRECTORY_SEPARATOR . basename($record['receipt_file']));

if (!is_file($file)) {
    http_response_code(404);
    echo 'Receipt file missing.';
    exit;
}

$extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
$mimeMap = [
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
    'pdf' => 'application/pdf',
];

header('Content-Type: ' . ($mimeMap[$extension] ?? 'application/octet-stream'));
header('Content-Length: ' . filesize($file));
header('Content-Disposition: inline; filename="' . basename($file) . '"');
readfile($file);
