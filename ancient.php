<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoLab - Ancient Modules</title>
    <link rel="stylesheet" href="studio.css">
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

    <main class="tasks-section">
        <div class="roadmap-header">
            <h2>Ancient Modules</h2>
        </div>

        <!-- The Stacked Task Bars from your Blueprint -->
        <div class="tasks-container">
            <a href="caesar_lab.php" class="task-bar">
                <span class="task-num">01</span>
                <span class="task-name">The Caesar Shift</span>
            </a>

            <a href="atbash_lab.php" class="task-bar">
                <span class="task-num">02</span>
                <span class="task-name">Atbash Cipher</span>
            </a>

            <a href="#" class="task-bar locked">
                <span class="task-num">03</span>
                <span class="task-name">Affine Math</span>
            </a>

            <a href="vigenere_lab.php" class="task-bar">
                <span class="task-num">04</span>
                <span class="task-name">Vigenère Square</span>
            </a>

            <a href="playfair_lab.php" class="task-bar">
                <span class="task-num">05</span>
                <span class="task-name">Playfair Matrix</span>
            </a>

            <a href="boss_lab.php" class="task-bar">
                <span class="task-num">06</span>
                <span class="task-name">Era Boss Challenge</span>
            </a>
        </div>
    </main>

</body>
</html>