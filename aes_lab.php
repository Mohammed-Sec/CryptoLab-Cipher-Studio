<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();

$completedTaskNames = LabProgress::completedTasks('Modern Cryptography');
$result = '';
if (isset($_GET['result']) && is_string($_GET['result'])) {
    $result = $_GET['result'];
}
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
    <title>CryptoLab - AES</title>
    <link rel="stylesheet" href="studio.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.2.0/crypto-js.min.js" defer></script>
    <script src="aes.js" defer></script>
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
            <h2>03. AES (Advanced Encryption Standard)</h2>
            <p>AES is a symmetric block cipher that encrypts 128-bit blocks using a substitution-permutation network. Watch the overview below.</p>
        </div>

        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>

        <div class="panel overview-panel">
            <h3>How AES Works</h3>
            <img class="overview-gif" src="img/aes_overview.gif" alt="Animated overview of the AES encryption process.">
            <p class="overview-note">Any text length works: the last block is filled with PKCS#7 padding and every 16-byte block is encrypted separately (ECB mode, used here for teaching only). The key must be exactly 16, 24 or 32 characters, which selects AES-128, AES-192 or AES-256.</p>
        </div>

        <div class="lab-grid">
            <!-- Left: Encryption Simulator -->
            <div class="panel control-panel">
                <h3>Encryption Simulator</h3>

                <label for="aes-key">Key (128 bit, 192  bit or 256 characters):</label>
                <input type="text" id="aes-key" class="input-key" placeholder="Enter your secret key..." autocomplete="off" spellcheck="false">
                <p class="crypto-error" id="aes-error" role="alert"></p>

                <label for="aes-plain">Input Text:</label>
                <textarea id="aes-plain" placeholder="Type text to encrypt, or to decrypt..."></textarea>

                <div class="task-answer-form">
                    <button type="button" id="aes-encrypt">Encrypt</button>
                    <button type="button" id="aes-decrypt">Decrypt</button>
                </div>

                <label for="aes-cipher">Output Text:</label>
                <textarea id="aes-cipher" readonly></textarea>
                <p id="aes-info"></p>
            </div>

            <!-- Right: 3 Questions & Boss Challenge -->
            <div class="panel questions-panel">
                <h3>Lab Tasks</h3>

                <div class="question">
                    <p><strong>Q1 (Encrypt):</strong> Encrypt the text <code>HELLO</code> with the key <code>SECRETKEY1234567</code>. Submit the output (lowercase hex).</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="aes_q1">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('AES Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q2 (Padding):</strong> Encrypt the 16-character text <code>ABCDEFGHIJKLMNOP</code> with any valid key. How many hex characters does the output have?</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="aes_q2">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('AES Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q3 (Rounds):</strong> You enter a valid key that is 24 characters long. How many rounds does the AES variant selected by that key use?</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="aes_q3">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('AES Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <!-- AES Boss Challenge -->
                <div class="challenge-box">
                    <h3>🔥 Boss Challenge</h3>
                    <p>Encrypt the text <code>CYB325{BLOCK_CIPHERS_ROCK}</code> with the key <code>CryptoLabKey2026</code>. Submit the output <code>CYB{output}</code>.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="aes_boss">
                        <input type="text" name="answer" placeholder="CYB{...}" class="q-input" required>
                        <button type="submit">Submit Flag</button>
                    </form>
                    <?php if (in_array('AES Boss Challenge', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
