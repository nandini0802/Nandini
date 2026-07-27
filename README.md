# GrammaAI – AI Grammar Correction Tool

A college project made with:

- HTML
- CSS
- JavaScript
- PHP
- MySQL

No API or API key is used. Grammar rules are stored in MySQL and processed locally in PHP.

## Features

- Modern responsive interface
- Light and dark mode
- Grammar, spelling, punctuation and subject–verb corrections
- Correction explanations and categories
- Word and character counter
- Copy corrected text
- MySQL correction history
- Automatic database and table creation
- Prepared statements for saving history
- No external grammar API

## How to run with XAMPP

1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Extract the project folder.
4. Copy `ai_grammar_correction_tool` into:
   `C:\xampp\htdocs\`
5. Open:
   `http://localhost/ai_grammar_correction_tool/`

The database, tables and default rules are created automatically on the first visit.

## Default database settings

File: `includes/db.php`

```php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ai_grammar_tool';
```

Change these values if your MySQL configuration is different.

## Main database tables

- `grammar_rules`: stores incorrect phrases, corrections and explanations.
- `correction_history`: stores original and corrected text.

## Important note

This project uses a rule-based grammar engine. It is called “AI Grammar Tool” for the project interface, but it does not use a machine-learning model or third-party AI service. This keeps it free, private and API-key independent.
