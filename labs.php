<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoLab - Lab Progression</title>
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

    <main class="roadmap-section">
        <div class="roadmap-header">
            <h2>Lab Progression</h2>
        </div>
        <div class="timeline-container">
            <div class="timeline-line"></div>

            <!-- Node 1: Ancient -->
            <a href="ancient.php" class="timeline-node">
                <div class="node-oval">
                    <div class="node-text">
                        <h3>1. Ancient Cryptography</h3>
                        <p>The origins of secret messages. Discover how early civilizations hid information before computers existed.</p>
                    </div>
                    <div class="node-icon">📜</div>
                </div>
            </a>

            <!-- Node 2: Modern -->
            <a href="modern.php" class="timeline-node">
                <div class="node-oval">
                    <div class="node-text">
                        <h3>2. Modern Cryptography</h3>
                        <p>The mechanical era. Explore the complex rotor machines and early computing algorithms that changed history.</p>
                    </div>
                    <div class="node-icon">⚙️</div>
                </div>
            </a>

            <!-- Node 3: Present -->
            <a href="#" class="timeline-node locked" aria-disabled="true">
                <div class="node-oval">
                    <div class="node-text">
                        <h3>3. Present Cryptography</h3>
                        <p>Contemporary digital security. Dive into the advanced mathematics and matrices securing today's internet.</p>
                    </div>
                    <div class="node-icon">🔒</div>
                </div>
            </a>
        </div>
    </main>
</body>
</html>