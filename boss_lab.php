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
    <title>CryptoLab - Era Boss Challenge</title>
    <link rel="stylesheet" href="studio.css">
    <script src="boss_lab.js" defer></script>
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
            <h2>06. Era Boss Challenge</h2>
            <p>Answer the 3 theoretical questions covering the first three ciphers and solve the 2 flag challenges to complete the Ancient Cryptography era.</p>
        </div>

        <?php if (isset($resultMessages[$result])): ?>
            <p class="task-result <?= $result === 'success' ? 'success' : 'error' ?>" role="status"><?= Security::escape($resultMessages[$result]) ?></p>
        <?php endif; ?>
        <div class="lab-grid">
            <div class="panel questions-panel">
                <h3>Theoretical Assessment</h3>
                <div class="question">
                    <p><strong>Q1 (Caesar):</strong> What is the maximum number of effective shift keys in a standard 26-letter Caesar cipher?</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="era_boss_q1">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Era Boss Q1', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="question">
                    <p><strong>Q2 (Atbash):</strong> Atbash is a monoalphabetic substitution cipher. What letter does 'Z' map to when encrypted?</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="era_boss_q2">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Era Boss Q2', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
                <div class="question">
                    <p><strong>Q3 (Affine):</strong> In Affine Math E(x) = (a*x + b) mod 26, what must the Greatest Common Divisor (GCD) of key 'a' and 26 equal?</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="era_boss_q3">
                    <input type="text" name="answer" placeholder="Enter answer..." class="q-input" autocomplete="off" required>
                    <button type="submit">Check Answer</button>
                </form>
                    <?php if (in_array('Era Boss Q3', $completedTaskNames, true)): ?><p class="task-complete">Completed</p><?php endif; ?>
                </div>
            </div>
            <div class="panel questions-panel">
                <h3>Flag Challenges</h3>
                <div class="challenge-box">
                    <h3>Flag 1: Vigenère Challenge</h3>
                    <p>Decrypt this Vigenère ciphertext using key <code>SECRET</code>:</p>
                    <p class="ciphertext-flag">UCD{M1K3G3J3_G1RY3V}</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="era_boss_flag1">
                    <input type="text" name="answer" placeholder="CYB{...}" class="q-input" autocomplete="off" required>
                    <button type="submit">Submit Flag</button>
                </form>
                    <?php if (in_array('Era Boss Flag 1', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
                <div class="challenge-box">
                    <h3>Flag 2: Playfair Challenge</h3>
                    <p>Decrypt the letters-only ciphertext using Playfair key <code>MATRIX</code>. Remove filler <code>X</code> between repeated letters and any padding <code>X</code> at the end. Use the unencrypted pattern for digits and symbols:</p>
                    <p class="ciphertext-flag">DWCOUKHWFC</p>
                    <p>Flag pattern: <code>???{?14?41?_?1?3?}</code> (each <code>?</code> is one letter).</p>
                <form method="POST" action="progress.php" class="task-answer-form">
                    <input type="hidden" name="csrf_token" value="<?= Security::escape(Security::csrfToken()) ?>">
                    <input type="hidden" name="task_id" value="era_boss_flag2">
                    <input type="text" name="answer" placeholder="CYB{...}" class="q-input" autocomplete="off" required>
                    <button type="submit">Submit Flag</button>
                </form>
                    <?php if (in_array('Era Boss Flag 2', $completedTaskNames, true)): ?><p class="task-complete">Challenge completed!</p><?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
