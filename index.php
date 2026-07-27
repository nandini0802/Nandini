<?php
require_once __DIR__ . '/includes/db.php';

$ruleCount = 0;
$historyCount = 0;

$result = $conn->query('SELECT COUNT(*) AS total FROM grammar_rules WHERE is_active = 1');
if ($result) {
    $ruleCount = (int) $result->fetch_assoc()['total'];
}

$result = $conn->query('SELECT COUNT(*) AS total FROM correction_history');
if ($result) {
    $historyCount = (int) $result->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AI Grammar Correction Tool built with HTML, CSS, JavaScript, PHP and MySQL.">
    <title>GrammaAI | Grammar Correction Tool</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>

    <header class="topbar">
        <a class="brand" href="index.php">
            <span class="brand-mark">G</span>
            <span>Gramma<span>AI</span></span>
        </a>
        <nav>
            <button class="nav-link active" data-section="editor">Editor</button>
            <button class="nav-link" data-section="history">History</button>
            <button id="themeToggle" class="icon-button" type="button" aria-label="Toggle theme">☾</button>
        </nav>
    </header>

    <main class="page-shell">
        <section class="hero">
            <div class="eyebrow">COLLEGE PROJECT • PHP + MYSQL</div>
            <h1>Write with confidence.<br><span>Correct grammar instantly.</span></h1>
            <p>
                A secure, database-powered grammar correction tool that works without
                external APIs or API keys.
            </p>
            <div class="stat-row">
                <div class="stat-card">
                    <strong><?= $ruleCount ?>+</strong>
                    <span>Grammar rules</span>
                </div>
                <div class="stat-card">
                    <strong><?= $historyCount ?></strong>
                    <span>Saved checks</span>
                </div>
                <div class="stat-card">
                    <strong>100%</strong>
                    <span>Local processing</span>
                </div>
            </div>
        </section>

        <section id="editorSection" class="workspace section-panel active">
            <div class="editor-card">
                <div class="card-header">
                    <div>
                        <span class="step-number">01</span>
                        <h2>Your text</h2>
                    </div>
                    <button id="sampleButton" class="text-button" type="button">Use sample</button>
                </div>

                <textarea
                    id="inputText"
                    maxlength="10000"
                    placeholder="Type or paste your paragraph here..."
                    aria-label="Text to correct"
                ></textarea>

                <div class="editor-footer">
                    <div class="counter-group">
                        <span><strong id="wordCount">0</strong> words</span>
                        <span><strong id="charCount">0</strong>/10,000</span>
                    </div>
                    <div class="action-group">
                        <button id="clearButton" class="button secondary" type="button">Clear</button>
                        <button id="correctButton" class="button primary" type="button">
                            <span class="button-icon">✦</span>
                            Correct grammar
                        </button>
                    </div>
                </div>
            </div>

            <div class="editor-card result-card">
                <div class="card-header">
                    <div>
                        <span class="step-number">02</span>
                        <h2>Corrected result</h2>
                    </div>
                    <div class="result-actions">
                        <span id="correctionBadge" class="badge">Ready</span>
                        <button id="copyButton" class="text-button" type="button">Copy</button>
                    </div>
                </div>

                <div id="resultText" class="result-text empty-state">
                    <div class="empty-icon">✓</div>
                    <h3>Your corrected text will appear here</h3>
                    <p>Enter text and select “Correct grammar”.</p>
                </div>

                <div id="analysisPanel" class="analysis-panel hidden">
                    <div class="analysis-heading">
                        <h3>Writing analysis</h3>
                        <span id="issueCount">0 suggestions</span>
                    </div>
                    <div id="changesList" class="changes-list"></div>
                </div>
            </div>
        </section>

        <section id="historySection" class="section-panel history-section">
            <div class="section-heading">
                <div>
                    <div class="eyebrow">RECENT ACTIVITY</div>
                    <h2>Correction history</h2>
                </div>
                <button id="clearHistoryButton" class="button secondary" type="button">Clear history</button>
            </div>
            <div id="historyList" class="history-list"></div>
        </section>

        <section class="features">
            <article>
                <span>⚡</span>
                <h3>Fast correction</h3>
                <p>Text is checked immediately using locally stored grammar rules.</p>
            </article>
            <article>
                <span>🔒</span>
                <h3>Private by design</h3>
                <p>No third-party API receives your text or personal information.</p>
            </article>
            <article>
                <span>🗄️</span>
                <h3>Database powered</h3>
                <p>Rules and correction history are managed through MySQL.</p>
            </article>
        </section>
    </main>

    <div id="toast" class="toast" role="status"></div>

    <footer>
        <p>GrammaAI • College Project • HTML, CSS, JavaScript, PHP &amp; MySQL</p>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>