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
    <title>CryptoLab - DES</title>
    <link rel="stylesheet" href="studio.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.2.0/crypto-js.min.js" defer></script>
    <script src="des.js" defer></script>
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
            <h2>02. DES (Data Encryption Standard)</h2>
            <p>DES is a symmetric block cipher built as a 16-round Feistel network on 64-bit blocks. Watch the overview below.</p>
        </div>

        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>

        <div class="panel overview-panel">
            <h3>How DES Works</h3>
            <img class="overview-gif" src="img/des_overview.gif" alt="Animated overview of the DES encryption process.">
            <p class="overview-note">Any text length works: the last block is filled with PKCS#7 padding and every 8-byte block is encrypted separately (ECB mode, used here for teaching only). The key must be exactly 8 characters (64 bits), of which only 56 are effective.</p>
        </div>

        <div class="lab-grid">
            <!-- Left: Encryption Simulator -->
            <div class="panel control-panel">
                <h3>Encryption Simulator</h3>

                <label for="des-key">Key (64 bit):</label>
                <input type="text" id="des-key" class="input-key" placeholder="Enter your secret key..." autocomplete="off" spellcheck="false">
                <p class="crypto-error" id="des-error" role="alert"></p>

                <label for="des-plain">Input Text:</label>
                <textarea id="des-plain" placeholder="Type text to encrypt, or to decrypt..."></textarea>

                <div class="task-answer-form">
                    <button type="button" id="des-encrypt">Encrypt</button>
                    <button type="button" id="des-decrypt">Decrypt</button>
                </div>

                <label for="des-cipher">Output Text:</label>
                <textarea id="des-cipher" readonly></textarea>
                <p id="des-info"></p>
            </div>

            <!-- Right: 3 Questions & Boss Challenge -->
            <div class="panel questions-panel">
                <h3>Lab Tasks</h3>

                <div class="question">
                    <p><strong>Q1 (Key size):</strong> How many <strong>effective</strong> key bits does DES have (excluding parity bits)?</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="des_q1">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('DES Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q2 (Encrypt):</strong> Encrypt the text <code>HELLO</code> with the key <code>KEY12345</code>. Submit the output</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="des_q2">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('DES Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q3 (Padding):</strong> Encrypt the 8-character text <code>SECURITY</code> with any valid key. How many hex characters does the output have?</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="des_q3">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('DES Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <!-- DES Boss Challenge -->
                <div class="challenge-box">
                    <h3>🔥 Boss Challenge</h3>
                    <p>Encrypt the text <code>DES_IS_OLD</code> with the key <code>Lab2026!</code>. Submit the output<code>CYB{output}</code>.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="des_boss">
                        <input type="text" name="answer" placeholder="CYB{...}" class="q-input" required>
                        <button type="submit">Submit Flag</button>
                    </form>
                    <?php if (in_array('DES Boss Challenge', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
