<?php
declare(strict_types=1);

function normaliseInput(string $text): string
{
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    return trim(preg_replace('/[ \t]+/', ' ', $text) ?? $text);
}

function preserveCase(string $original, string $replacement): string
{
    $letters = preg_replace('/[^A-Za-z]/', '', $original) ?? '';

    if ($letters !== '' && strtoupper($letters) === $letters) {
        return strtoupper($replacement);
    }

    if ($original !== '' && ctype_upper(substr($original, 0, 1))) {
        return ucfirst($replacement);
    }

    return $replacement;
}

function correctGrammar(mysqli $conn, string $input): array
{
    $text = ' ' . normaliseInput($input) . ' ';
    $changes = [];

    $result = $conn->query("
        SELECT incorrect_phrase, correct_phrase, explanation, category
        FROM grammar_rules
        WHERE is_active = 1
        ORDER BY CHAR_LENGTH(incorrect_phrase) DESC
    ");

    if ($result) {
        while ($rule = $result->fetch_assoc()) {
            $incorrect = $rule['incorrect_phrase'];
            $correct = $rule['correct_phrase'];

            $pattern = '/' . preg_quote($incorrect, '/') . '/iu';
            $matchedCount = preg_match_all($pattern, $text, $matches);

            if ($matchedCount > 0) {
                foreach ($matches[0] as $matchedText) {
                    $changes[] = [
                        'from' => trim($matchedText),
                        'to' => trim(preserveCase(trim($matchedText), trim($correct))),
                        'explanation' => $rule['explanation'],
                        'category' => $rule['category']
                    ];
                }

                $text = preg_replace_callback(
                    $pattern,
                    static fn(array $match): string => ' ' . preserveCase(
                        trim($match[0]),
                        trim($correct)
                    ) . ' ',
                    $text
                ) ?? $text;
            }
        }
        $result->free();
    }

    // Clean spacing before punctuation.
    $text = preg_replace('/\s+([,.;!?])/', '$1', $text) ?? $text;
    $text = preg_replace('/([,.;!?])([^\s\n])/', '$1 $2', $text) ?? $text;
    $text = preg_replace('/ {2,}/', ' ', $text) ?? $text;

    // Capitalise the first letter of each sentence.
    $text = preg_replace_callback(
        '/(^|[.!?]\s+)([a-z])/',
        static fn(array $m): string => $m[1] . strtoupper($m[2]),
        trim($text)
    ) ?? trim($text);

    // Add final punctuation when the text ends with a letter or number.
    if ($text !== '' && preg_match('/[\p{L}\p{N}]$/u', $text)) {
        $text .= '.';
        $changes[] = [
            'from' => 'Missing final punctuation',
            'to' => 'Added full stop',
            'explanation' => 'Complete sentences should normally end with punctuation.',
            'category' => 'Punctuation'
        ];
    }

    return [
        'corrected_text' => $text,
        'changes' => $changes,
        'count' => count($changes)
    ];
}

function saveHistory(mysqli $conn, string $original, string $corrected, int $count): void
{
    $stmt = $conn->prepare("
        INSERT INTO correction_history
        (original_text, corrected_text, corrections_count)
        VALUES (?, ?, ?)
    ");

    if ($stmt) {
        $stmt->bind_param('ssi', $original, $corrected, $count);
        $stmt->execute();
        $stmt->close();
    }
}
?>