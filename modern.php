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
            <h2>Modern Modules</h2>
            <p>Master modern ciphers that's govern the digital age</p>
        </div>

        <!-- The Stacked Task Bars from your Blueprint -->
        <div class="tasks-container">
            <a href="des_lab.php" class="task-bar">
                <span class="task-num">01</span>
                <span class="task-name">DES</span>
            </a>

            <a href="aes_lab.php" class="task-bar">
                <span class="task-num">02</span>
                <span class="task-name">AES</span>
            </a>
        </div>
    </main>

</body>
</html>