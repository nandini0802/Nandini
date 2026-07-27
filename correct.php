<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Only POST requests are allowed.']);
    exit;
}

$rawBody = file_get_contents('php://input');
$data = json_decode($rawBody ?: '', true);
$text = isset($data['text']) ? (string) $data['text'] : '';

if (trim($text) === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Please enter some text.']);
    exit;
}

if (mb_strlen($text) > 10000) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Text must be under 10,000 characters.']);
    exit;
}

$result = correctGrammar($conn, $text);
saveHistory($conn, $text, $result['corrected_text'], $result['count']);

echo json_encode([
    'success' => true,
    'corrected_text' => $result['corrected_text'],
    'changes' => $result['changes'],
    'count' => $result['count'],
    'words' => str_word_count($result['corrected_text'])
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>