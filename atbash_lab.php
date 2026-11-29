<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();

$completedTaskNames = LabProgress::completedTasks();
$result = $_GET['result'] ?? '';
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
    <title>CryptoLab - The Atbash Cipher</title>
    <link rel="stylesheet" href="studio.css">
    <script src="atbash.js" defer></script>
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
            <h2>02. The Atbash Cipher</h2>
            <p>The Atbash Cipher is a substitution cipher that reverses the alphabet. Each letter is replaced with its opposite: <strong>A</strong> becomes <strong>Z</strong>, <strong>B</strong> becomes <strong>Y</strong>, and so on. It does not use a key, and the same process is used for encryption and decryption.</p>
        </div>

        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>

        <div class="lab-grid">
            <!-- Left: Atbash Encryption Simulator -->
            <div class="panel control-panel">
                <h3>Encryption Simulator</h3>

                <div class="alphabet-mapping">
                    <div id="plain-alphabet">A B C D E F G H I J K L M N O P Q R S T U V W X Y Z</div>
                    <div id="cipher-alphabet">Z Y X W V U T S R Q P O N M L K J I H G F E D C B A</div>
                </div>

                <p>No key is needed. Atbash works the same way for encryption and decryption.</p>

                <label for="plaintext">Input Text:</label>
                <textarea id="plaintext" placeholder="Type text to encrypt or decrypt..."></textarea>

                <label for="ciphertext">Output Text:</label>
                <textarea id="ciphertext" readonly></textarea>
            </div>

            <!-- Right: 3 Questions & Boss Challenge -->
            <div class="panel questions-panel">
                <h3>Lab Tasks</h3>

                <div class="question">
                    <p><strong>Q1 (Encrypt):</strong> Encrypt the word <code>NETWORK</code> using Atbash.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="atbash_q1">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('Atbash Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q2 (Decrypt):</strong> Decrypt the ciphertext <code>SVOOL</code> using Atbash.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="atbash_q2">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('Atbash Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q3 (Encrypt):</strong> Encrypt the word <code>SECURITY</code> using Atbash.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="atbash_q3">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('Atbash Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <!-- Atbash Boss Challenge -->
                <div class="challenge-box">
                    <h3>🔥 Boss Challenge</h3>
                    <p>Decrypt this flag using the Atbash Cipher. Remember that Atbash reverses letters but leaves numbers and symbols unchanged.</p>
                    <p class="ciphertext-flag">XBY{ZGYZHS_XRKSVI_NZHGVI}</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="atbash_boss">
                        <input type="text" name="answer" placeholder="CYB{...}" class="q-input" required>
                        <button type="submit">Submit Flag</button>
                    </form>
                    <?php if (in_array('Atbash Boss Challenge', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
