<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();
?>
<?php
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
    <title>CryptoLab - The Caesar Shift</title>
    <link rel="stylesheet" href="studio.css">
    <script src="caesar.js" defer></script>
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
            <h2>01. The Caesar Shift</h2>
            <p>The Caesar Cipher is a substitution cipher where each letter in the plaintext is shifted a certain number of places down the alphabet. For example, with a shift of 1, <strong>A</strong> becomes <strong>B</strong>. Used by Julius Caesar for military commands, it is the foundation of all character-manipulation encryption.</p>
        </div>


        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>
        <div class="lab-grid">
            <!-- Left: Interactive A-Z Simulator -->
            <div class="panel control-panel">
                <h3>Encryption Simulator</h3>

                <div class="alphabet-mapping">
                    <div id="plain-alphabet">A B C D E F G H I J K L M N O P Q R S T U V W X Y Z</div>
                    <div id="cipher-alphabet">D E F G H I J K L M N O P Q R S T U V W X Y Z A B C</div>
                </div>

                <label for="shift">Shift Key: <span id="shift-value">3</span></label>
                <input type="range" id="shift" min="1" max="25" value="3">

                <label for="plaintext">Input Text:</label>
                <textarea id="plaintext" placeholder="Type here to watch the letters shift..."></textarea>

                <label for="ciphertext">Output Text:</label>
                <textarea id="ciphertext" readonly></textarea>
            </div>

            <!-- Right: 3 Questions & Boss Challenge -->
            <div class="panel questions-panel">
                <h3>Lab Tasks</h3>

                <div class="question">
                    <p><strong>Q1 (Encrypt):</strong> Encrypt the word <code>NETWORK</code> with a shift of 5.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="caesar_q1">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('Caesar Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q2 (Decrypt):</strong> Decrypt the word <code>VHFUHW</code> using a shift of 3.</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="caesar_q2">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('Caesar Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <div class="question">
                    <p><strong>Q3 (Decrypt):</strong> Bruteforce this ciphertext (Unknown shift): <code>WTAAD</code></p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="caesar_q3">
                        <input type="text" name="answer" placeholder="Enter answer..." class="q-input" required>
                        <button type="submit">Check Answer</button>
                    </form>
                    <?php if (in_array('Caesar Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>

                <!-- Double Encryption Boss Challenge -->
                <div class="challenge-box">
                    <h3>🔥 Boss Challenge</h3>
                    <p>This flag was encrypted using the Caesar Cipher <strong>two times in a row</strong>. First with a shift of 4, then immediately with a shift of 7.</p>
                    <p class="ciphertext-flag">NJM{19377648927OSMIXLDQ}</p>
                    <form method="POST" action="progress.php" class="task-answer-form">
                        <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                        <input type="hidden" name="task_id" value="caesar_boss">
                        <input type="text" name="answer" placeholder="CYB{...}" class="q-input" required>
                        <button type="submit">Submit Flag</button>
                    </form>
                    <?php if (in_array('Caesar Boss Challenge', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</body>
</html>