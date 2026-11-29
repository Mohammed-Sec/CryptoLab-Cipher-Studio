<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();
$completedTasks = LabProgress::completedCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CryptoLab - Learn</title>
    <link rel="stylesheet" href="studio.css">
    <script src="studio.js" defer></script>
</head>
<body>
    <header>
        <nav class="top-nav">
            <h1>CYB325_LAB</h1>
            <ul>
                <li><a href="studio.php"class="active">Home</a></li>
                <li><a href="labs.php" >Learn</a></li>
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

    <main class="learning-section">
        <div class="dashboard-welcome">
            <h2>Welcome to CryptoLab, <?= Security::escape($_SESSION['username'] ?? '') ?>!</h2>
            <p>You have completed <strong><?= (int)$completedTasks ?></strong> lab task(s).</p>
        </div>
       <div class="content">
    <h2>System_Architecture: Cryptography</h2>
    <p class="intro-desc">Forget the theoretical definitions. If you don't understand how data is scrambled at the byte level, you're flying blind when testing a network. This lab is built to strip away the automated tools and break down the raw math and logic behind the encryption engines we encounter in CTF challenges and real-world penetration testing.</p>
    
    <div class="static-text">
        <h3>Why We Build from Scratch:</h3>
        <ul>
            <li><strong>Manual Implementation over Crutches:</strong> Automated tools can only take you so far. By visually breaking down how a Caesar shift, Playfair matrix, or AES block actually functions, you build the capability to write your own custom decryption scripts (like custom Java brute-forcers) when standard tools fail.</li>
            <li><strong>Exploiting Weak Architecture:</strong> Cryptography is mathematically secure, but human implementation rarely is. We study the matrix and substitution structures to spot bad padding, weak IVs, and flawed logic that can be exploited.</li>
            <li><strong>Weaponizing Intercepted Traffic:</strong> Pulling packets off a network during reconnaissance is useless if the payload is encrypted. Mastering frequency analysis and block cipher mechanics is what turns intercepted garbage data into readable plain text credentials.</li>
        </ul>

        <h3>The Lab Progression:</h3>
        <p>We are starting at the foundation with classical rotational and polyalphabetic substitution. Once the basic character manipulation is clear, the modules will scale up to symmetric block ciphers, matrix transformations, and asymmetric key exchanges.</p>
    </div>
</div>
        
        <div class="terminal-container">
            <div class="terminal-header">
                <span class="btn red"></span>
                <span class="btn yellow"></span>
                <span class="btn green"></span>
                <span class="title">root@kali:~/cyb325/crypto</span>
            </div>
            <div class="terminal-body" id="terminal-body">
                <span id="terminal-text"></span><span class="cursor">_</span>
            </div>
        </div>
    </main>
</body>
</html>