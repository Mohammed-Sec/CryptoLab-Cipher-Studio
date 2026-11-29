<?php
require_once __DIR__ . '/app.php';
Auth::requireLogin();

$taskId = $_POST['task_id'] ?? '';
if (!is_string($taskId)) {
    $taskId = '';
}

// Send the student back to the same lab after checking the answer.
$parts = explode('_', $taskId);
$lab = $parts[0];
$pages = [
    'caesar' => 'caesar_lab.php',
    'atbash' => 'atbash_lab.php',
    'vigenere' => 'vigenere_lab.php',
    'playfair' => 'playfair_lab.php',
    'des' => 'des_lab.php',
    'aes' => 'aes_lab.php',
    'era' => 'boss_lab.php'
];
$page = $pages[$lab] ?? 'labs.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrfToken()) {
    Security::redirect($page . '?result=invalid');
}

$result = LabProgress::submitTask($taskId, $_POST['answer'] ?? '');
Security::redirect($page . '?result=' . urlencode($result));
