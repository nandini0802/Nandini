<?php
declare(strict_types=1);

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ai_grammar_tool';

$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    http_response_code(500);
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    http_response_code(500);
    die('Unable to create database: ' . $conn->error);
}

if (!$conn->select_db($database)) {
    http_response_code(500);
    die('Unable to select database: ' . $conn->error);
}

$rulesTable = "
CREATE TABLE IF NOT EXISTS grammar_rules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    incorrect_phrase VARCHAR(255) NOT NULL UNIQUE,
    correct_phrase VARCHAR(255) NOT NULL,
    explanation VARCHAR(500) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Grammar',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

$historyTable = "
CREATE TABLE IF NOT EXISTS correction_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    original_text TEXT NOT NULL,
    corrected_text TEXT NOT NULL,
    corrections_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB";

if (!$conn->query($rulesTable) || !$conn->query($historyTable)) {
    http_response_code(500);
    die('Unable to initialise database tables: ' . $conn->error);
}

$defaultRules = [
    [' i am ', ' I am ', 'The pronoun “I” must always be capitalised.', 'Capitalisation'],
    [' i was ', ' I was ', 'The pronoun “I” must always be capitalised.', 'Capitalisation'],
    [' i have ', ' I have ', 'The pronoun “I” must always be capitalised.', 'Capitalisation'],
    [' i will ', ' I will ', 'The pronoun “I” must always be capitalised.', 'Capitalisation'],
    [' their is ', ' there is ', 'Use “there” when referring to existence or place.', 'Word choice'],
    [' their are ', ' there are ', 'Use “there” when referring to existence.', 'Word choice'],
    [' your going ', ' you’re going ', 'Use “you’re” as the contraction of “you are”.', 'Contractions'],
    [' your welcome ', ' you’re welcome ', 'Use “you’re” as the contraction of “you are”.', 'Contractions'],
    [' its a ', ' it’s a ', 'Use “it’s” when you mean “it is”.', 'Contractions'],
    [' its been ', ' it’s been ', 'Use “it’s” when you mean “it has”.', 'Contractions'],
    [' alot ', ' a lot ', '“A lot” is written as two words.', 'Spelling'],
    [' recieve ', ' receive ', 'The correct spelling is “receive”.', 'Spelling'],
    [' definately ', ' definitely ', 'The correct spelling is “definitely”.', 'Spelling'],
    [' seperate ', ' separate ', 'The correct spelling is “separate”.', 'Spelling'],
    [' occured ', ' occurred ', 'The correct spelling is “occurred”.', 'Spelling'],
    [' goverment ', ' government ', 'The correct spelling is “government”.', 'Spelling'],
    [' enviroment ', ' environment ', 'The correct spelling is “environment”.', 'Spelling'],
    [' becuase ', ' because ', 'The correct spelling is “because”.', 'Spelling'],
    [' thier ', ' their ', 'The correct spelling is “their”.', 'Spelling'],
    [' dont ', ' don’t ', 'Use an apostrophe in the contraction “don’t”.', 'Punctuation'],
    [' doesnt ', ' doesn’t ', 'Use an apostrophe in the contraction “doesn’t”.', 'Punctuation'],
    [' didnt ', ' didn’t ', 'Use an apostrophe in the contraction “didn’t”.', 'Punctuation'],
    [' cant ', ' can’t ', 'Use an apostrophe in the contraction “can’t”.', 'Punctuation'],
    [' wont ', ' won’t ', 'Use an apostrophe in the contraction “won’t”.', 'Punctuation'],
    [' should of ', ' should have ', 'Use “should have”, not “should of”.', 'Grammar'],
    [' could of ', ' could have ', 'Use “could have”, not “could of”.', 'Grammar'],
    [' would of ', ' would have ', 'Use “would have”, not “would of”.', 'Grammar'],
    [' more better ', ' better ', '“Better” is already comparative.', 'Grammar'],
    [' most easiest ', ' easiest ', '“Easiest” is already superlative.', 'Grammar'],
    [' he go ', ' he goes ', 'Use “goes” with third-person singular subjects.', 'Subject–verb agreement'],
    [' she go ', ' she goes ', 'Use “goes” with third-person singular subjects.', 'Subject–verb agreement'],
    [' he have ', ' he has ', 'Use “has” with third-person singular subjects.', 'Subject–verb agreement'],
    [' she have ', ' she has ', 'Use “has” with third-person singular subjects.', 'Subject–verb agreement'],
    [' they was ', ' they were ', 'Use “were” with the plural subject “they”.', 'Subject–verb agreement'],
    [' we was ', ' we were ', 'Use “were” with the plural subject “we”.', 'Subject–verb agreement']
];

$stmt = $conn->prepare("
    INSERT IGNORE INTO grammar_rules
    (incorrect_phrase, correct_phrase, explanation, category)
    VALUES (?, ?, ?, ?)
");

if ($stmt) {
    foreach ($defaultRules as $rule) {
        $stmt->bind_param('ssss', $rule[0], $rule[1], $rule[2], $rule[3]);
        $stmt->execute();
    }
    $stmt->close();
}
?>