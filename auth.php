<?php
require_once __DIR__ . '/app.php';

$action = $_GET['action'] ?? '';

if ($action === 'state' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    echo json_encode([
        'csrf_token' => Security::csrfToken(),
        'authenticated' => Auth::isLoggedIn(),
        'flash' => Security::getFlash(),
    ]);
    exit;
}

// if one of conditions false
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Security::verifyCsrfToken()) {
    Security::setFlash('Your request could not be verified. Please try again.', 'error', 'login');
    Security::redirect('index.html?form=login');
}

if ($action === 'login') {
    $identifier = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($identifier) || !is_string($password) || trim($identifier) === '' || $password === '' || strlen($identifier) > 100) {
        Security::setFlash('Enter your username or email and password.', 'error', 'login');
        Security::redirect('index.html?form=login');
    }

    try {
        if (Auth::login(trim($identifier), $password)) {
            Security::redirect('studio.php');
        }
        Security::setFlash('Incorrect username/email or password.', 'error', 'login');
    } catch (PDOException $exception) {
        error_log('Login error: ' . $exception->getMessage());
        Security::setFlash('Something went wrong. Please try again.', 'error', 'login');
    }

    Security::redirect('index.html?form=login');
}

if ($action === 'register') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($username) || !is_string($email) || !is_string($password)) {
        Security::setFlash('Please check the information you entered.', 'error', 'register');
        Security::redirect('index.html?form=register');
    }

    [$success, $message] = Auth::register(trim($username), trim($email), $password);
    if ($success) {
        Security::redirect('studio.php');
    }

    Security::setFlash($message, 'error', 'register');
    Security::redirect('index.html?form=register');
}

if ($action === 'logout') {
    Auth::logout();
    Security::redirect('index.html');
}

Security::redirect('index.html');
