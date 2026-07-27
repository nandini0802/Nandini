<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $conn->query('TRUNCATE TABLE correction_history');
    echo json_encode(['success' => true]);
    exit;
}

$result = $conn->query("
    SELECT id, original_text, corrected_text, corrections_count, created_at
    FROM correction_history
    ORDER BY id DESC
    LIMIT 10
");

$history = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    $result->free();
}

echo json_encode(['success' => true, 'history' => $history], JSON_UNESCAPED_UNICODE);
?>