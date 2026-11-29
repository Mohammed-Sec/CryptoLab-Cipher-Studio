<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();

$completedTaskNames = LabProgress::completedTasks();
$result = is_string($_GET['result'] ?? null) ? $_GET['result'] : '';
$resultMessages = [
    'success' => 'Correct answer! Your progress has been saved.',
    'incorrect' => 'That answer is not correct. Try again.',
    'invalid' => 'The request could not be verified. Please try again.',
    'error' => 'Your progress could not be saved. Please try again.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoLab - Playfair Matrix</title>
    <link rel="stylesheet" href="studio.css">
    <script src="playfair.js" defer></script>
    <style>
        .matrix-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            margin: 15px 0;
            background: #0a1224;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }
        .matrix-cell {
            background: rgba(16, 185, 129, 0.1);
            color: var(--accent-primary);
            font-family: 'Fira Code', monospace;
            font-weight: bold;
            text-align: center;
            padding: 10px 0;
            border-radius: 4px;
            border: 1px solid rgba(16, 185, 129, 0.2);
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <header>
        <nav class="top-nav">
            <h1>CYB325_LAB</h1>
            <ul>
                <li><a href="studio.php">Home</a></li>
                <li><a href="labs.php" class="active">Learn</a></li>
                <li><a href="#" aria-disabled="true" title="Coming soon">Arena</a></li>
            </ul>
        </nav>
        <div class="account-bar">
            <span>Signed in as <strong><?= Security::escape($_SESSION['username'] ?? '') ?></strong></span>
            <form method="POST" action="auth.php?action=logout">
                <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                <button type="submit" class="logout-button">Log out</button>
            </form>
        </div>
    </header>
    <main class="lab-workspace">
        <div class="lab-header">
            <h2>05. Playfair Matrix</h2>
            <p>The Playfair Cipher encrypts pairs of letters (digraphs) using a 5x5 grid generated from a keyword. Letters <strong>I</strong> and <strong>J</strong> share the same cell.</p>
            <img class="overview-gif" src="img/playfair_overview.gif" alt="Animated overview of the playfair encryption process.">
        </div>

        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>
        <div class="lab-grid">
            <div class="panel control-panel">
                <h3>Encryption Simulator</h3>
                <label for="playfair-key">Secret Key:</label>
                <input type="text" id="playfair-key" value="MONARCHY" placeholder="Enter keyword..." class="q-input" style="margin-bottom: 10px;">
                <label>5x5 Key Matrix (Live View):</label>
                <div id="matrix-display" class="matrix-grid"></div>
                <label for="plaintext">Input Text:</label>
                <textarea id="plaintext" placeholder="Type text to encrypt or decrypt..."></textarea>
                <div class="task-answer-form">
                    <button type="button" id="playfair-encrypt">Encrypt</button>
                    <button type="button" id="playfair-decrypt">Decrypt</button>
                </div>
                <label for="ciphertext">Output Text:</label>
                <textarea id="ciphertext" readonly></textarea>
            </div>
            <div class="panel questions-panel">
                <h3>Lab Tasks</h3>
                <div class="question">
                    <p><strong>Q1 (Encrypt):</strong> Encrypt the word <code>BALLOON</code> using key <code>MONARCHY</code>.</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="playfair_q1">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Playfair Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="question">
                    <p><strong>Q2 (Decrypt):</strong> Decrypt ciphertext <code>GAPH</code> using key <code>MONARCHY</code>.</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="playfair_q2">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Playfair Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="question">
                    <p><strong>Q3 (Encrypt):</strong> Encrypt the word <code>SECRET</code> using key <code>PLAYFAIR</code>.</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="playfair_q3">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Playfair Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="challenge-box">
                    <h3>🔥 Boss Challenge</h3>
                    <p>Decrypt the letters-only ciphertext with Playfair key <code>SECURITY</code>. Remove any trailing filler <code>X</code>, then place the letters into the flag pattern. Digits and symbols were not encrypted:</p>
                    <p class="ciphertext-flag">YGKZTGEPBEVOEIUZ</p>
                    <p>Flag pattern: <code>???{?14??41?_?4??1?_?4??3?}</code> (each <code>?</code> is one letter).</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="playfair_boss">
                    <input type="text" name="answer" placeholder="CYB{...}" class="q-input" autocomplete="off" required>
                    <button type="submit">Submit Flag</button>
                </form>
                    <?php if (in_array('Playfair Boss Challenge', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
