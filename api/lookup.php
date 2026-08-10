<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json; charset=utf-8');

$barcode = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (is_array($payload)) {
        $barcode = (string)($payload['barcode'] ?? '');
    }
    if ($barcode === '') {
        $barcode = (string)($_POST['barcode'] ?? '');
    }
} else {
    $barcode = (string)($_GET['barcode'] ?? '');
}

$result = lookup_barcode($barcode);
echo json_encode($result, JSON_UNESCAPED_UNICODE);
