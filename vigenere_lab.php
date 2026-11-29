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
    <title>CryptoLab - Vigenère Square</title>
    <link rel="stylesheet" href="studio.css">
    <script src="vigenere.js" defer></script>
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
            <h2>04. Vigenère Square</h2>
            <p>The Vigenère Cipher is a polyalphabetic substitution method using a repeating keyword to shift each character in the message: <code>C_i = (P_i + K_i) mod 26</code>.</p>
            <img class="overview-gif" src="img/vigenere_overview.gif" alt="Animated overview of the DES encryption process.">

        </div>

        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>
        <div class="lab-grid">
            <div class="panel control-panel">
                <h3>Encryption Simulator</h3>
                <label for="vigenere-key">Secret Key (Word):</label>
                <input type="text" id="vigenere-key" value="KEY" placeholder="Enter keyword..." class="q-input" style="margin-bottom: 15px;">
                <label for="plaintext">Input Text:</label>
                <textarea id="plaintext" placeholder="Type text to encrypt or decrypt..."></textarea>
                <div class="task-answer-form">
                    <button type="button" id="vigenere-encrypt">Encrypt</button>
                    <button type="button" id="vigenere-decrypt">Decrypt</button>
                </div>
                <label for="ciphertext">Output Text:</label>
                <textarea id="ciphertext" readonly></textarea>
            </div>
            <div class="panel questions-panel">
                <h3>Lab Tasks</h3>
                <div class="question">
                    <p><strong>Q1 (Encrypt):</strong> Encrypt the word <code>NETWORK</code> using the key <code>KEY</code>.</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="vigenere_q1">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Vigenere Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="question">
                    <p><strong>Q2 (Decrypt):</strong> Decrypt the ciphertext <code>RIJVS</code> using the key <code>KEY</code>.</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="vigenere_q2">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Vigenere Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="question">
                    <p><strong>Q3 (Decrypt):</strong> Decrypt the word <code>LXFOPVE</code> encrypted with key <code>LEMON</code>.</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="vigenere_q3">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Vigenere Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="challenge-box">
                    <h3>🔥 Boss Challenge</h3>
                    <p>Decrypt this flag encrypted with the Vigenère Cipher using key <code>CYBER</code>:</p>
                    <p class="ciphertext-flag">EWC{Z1X3P3P3_D1TY3T_I3Z}</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="vigenere_boss">
                    <input type="text" name="answer" placeholder="CYB{...}" class="q-input" autocomplete="off" required>
                    <button type="submit">Submit Flag</button>
                </form>
                    <?php if (in_array('Vigenere Boss Challenge', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
