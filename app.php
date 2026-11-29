<?php
/**
 * Shared application code for CYB325.
 * Contains database access and reusable classes to keep the project small.
 */

class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $host = 'localhost';
            $database = 'project';
            $username = 'root';
            $password = '';

            try {
                self::$connection = new PDO(
                    "mysql:host={$host};dbname={$database};charset=utf8mb4",
                    $username,
                    $password,
                    [
                        // throw exceptions
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        // return resolts as asocitive array
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        // using real Prepared Statements
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $exception) {
                error_log('Database connection failed: ' . $exception->getMessage());
                http_response_code(500);
                exit('Unable to connect to the database. Check the settings in app.php and make sure MySQL is running.');
            }
        }

        return self::$connection;
    }
}

class Security
{
    public static function startSession(): void
    {
        // if session not sratred yet
        if (session_status() === PHP_SESSION_NONE) {
            $httpsEnabled = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            ini_set('session.use_strict_mode', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $httpsEnabled,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    // to show data in html securly
    public static function escape($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    // flash messages is temporary messages
    public static function setFlash(string $message, string $type = 'info', string $form = 'login'): void
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type,
            'form' => $form,
        ];
    }

    public static function getFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];
        // delete message from array
        unset($_SESSION['flash']);
        return $flash; // return the message
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}

class Auth
{
    public static function isLoggedIn(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            Security::setFlash('Please sign in to access that page.', 'error', 'login');
            Security::redirect('index.html?form=login');
        }
    }

    public static function userId(): int
    {
        return (int)($_SESSION['user_id'] ?? 0);
    }

    public static function login(string $identifier, string $password): bool
    {
        // using prepare and :email and :username to prevent sql inject
        $statement = Database::connection()->prepare(
            'SELECT id, username, password_hash
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $statement->execute([
            'username' => $identifier,
            'email' => $identifier,
        ]);

        // fetch data from database
        $user = $statement->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        self::startUserSession((int)$user['id'], $user['username']);
        return true;
    }

    public static function register(string $username, string $email, string $password): array
    {
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/D', $username)) {
            return [false, 'Username must be 3–50 characters and use only letters, numbers, dots, underscores, or hyphens.'];
        }


        if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [false, 'Enter a valid email address (maximum 100 characters).'];
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            return [false, 'Password must contain between 8 and 72 Bytes.'];
        }

        try {
            $statement = Database::connection()->prepare(
                'INSERT INTO users (username, email, password_hash)
                 VALUES (:username, :email, :password_hash)'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            self::startUserSession((int)Database::connection()->lastInsertId(), $username);
            return [true, ''];
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                return [false, 'That username or email is already registered.'];
            }

            error_log('Registration error: ' . $exception->getMessage());
            return [false, 'Something went wrong. Please try again.'];
        }
    }

    private static function startUserSession(int $userId, string $username): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 10000,
                'path' => $cookie['path'],
                'domain' => $cookie['domain'],
                'secure' => $cookie['secure'],
                'httponly' => $cookie['httponly'],
                'samesite' => 'Lax',
            ]);
        }

        session_destroy();
    }
}

class LabProgress
{
    // Ancient is the default for the older labs. Each task sets its own era below.
    private const DEFAULT_ERA_NAME = 'Ancient Cryptography';

    private const TASKS = [
        // Ancient Cryptography
        'caesar_q1' => ['answer' => 'SJYBTWP', 'name' => 'Caesar Q1', 'era' => 'Ancient Cryptography'],
        'caesar_q2' => ['answer' => 'SECRET', 'name' => 'Caesar Q2', 'era' => 'Ancient Cryptography'],
        'caesar_q3' => ['answer' => 'HELLO', 'name' => 'Caesar Q3', 'era' => 'Ancient Cryptography'],
        'caesar_boss' => ['answer' => 'CYB{19377648927DHBXMASF}', 'name' => 'Caesar Boss Challenge', 'era' => 'Ancient Cryptography'],

        'atbash_q1' => ['answer' => 'MVGDLIP', 'name' => 'Atbash Q1', 'era' => 'Ancient Cryptography'],
        'atbash_q2' => ['answer' => 'HELLO', 'name' => 'Atbash Q2', 'era' => 'Ancient Cryptography'],
        'atbash_q3' => ['answer' => 'HVXFIRGB', 'name' => 'Atbash Q3', 'era' => 'Ancient Cryptography'],
        'atbash_boss' => ['answer' => 'CYB{ATBASH_CIPHER_MASTER}', 'name' => 'Atbash Boss Challenge', 'era' => 'Ancient Cryptography'],

        'vigenere_q1' => ['answer' => 'XIRGSPU', 'name' => 'Vigenere Q1', 'era' => 'Ancient Cryptography'],
        'vigenere_q2' => ['answer' => 'HELLO', 'name' => 'Vigenere Q2', 'era' => 'Ancient Cryptography'],
        'vigenere_q3' => ['answer' => 'ATTACKA', 'name' => 'Vigenere Q3', 'era' => 'Ancient Cryptography'],
        'vigenere_boss' => ['answer' => 'CYB{V1G3N3R3_C1PH3R_K3Y}', 'name' => 'Vigenere Boss Challenge', 'era' => 'Ancient Cryptography'],

        'playfair_q1' => ['answer' => 'IBSUPMNA', 'name' => 'Playfair Q1', 'era' => 'Ancient Cryptography'],
        'playfair_q2' => ['answer' => 'INFO', 'name' => 'Playfair Q2', 'era' => 'Ancient Cryptography'],
        'playfair_q3' => ['answer' => 'NKDBMN', 'name' => 'Playfair Q3', 'era' => 'Ancient Cryptography'],
        'playfair_boss' => ['answer' => 'CYB{P14YF41R_M4TR1X_M4ST3R}', 'name' => 'Playfair Boss Challenge', 'era' => 'Ancient Cryptography'],

        'era_boss_q1' => ['answer' => '25', 'name' => 'Era Boss Q1', 'era' => 'Ancient Cryptography'],
        'era_boss_q2' => ['answer' => 'A', 'name' => 'Era Boss Q2', 'era' => 'Ancient Cryptography'],
        'era_boss_q3' => ['answer' => '1', 'name' => 'Era Boss Q3', 'era' => 'Ancient Cryptography'],
        'era_boss_flag1' => ['answer' => 'CYB{V1G3N3R3_C1PH3R}', 'name' => 'Era Boss Flag 1', 'era' => 'Ancient Cryptography'],
        'era_boss_flag2' => ['answer' => 'CYB{P14Y41F_C1P3H}', 'name' => 'Era Boss Flag 2', 'era' => 'Ancient Cryptography'],

        // Modern Cryptography
        'des_q1' => ['answer' => '56', 'name' => 'DES Q1', 'era' => 'Modern Cryptography'],
        'des_q2' => ['answer' => '56A9C694B8600E54', 'name' => 'DES Q2', 'era' => 'Modern Cryptography'],
        'des_q3' => ['answer' => '32', 'name' => 'DES Q3', 'era' => 'Modern Cryptography'],
        'des_boss' => ['answer' => 'CYB{F8CF0CEBA5BF5058E145FCB89CF2AEA5}', 'name' => 'DES Boss Challenge', 'era' => 'Modern Cryptography'],

        'aes_q1' => ['answer' => '282D9611E0E945B35CFDE96244A368BC', 'name' => 'AES Q1', 'era' => 'Modern Cryptography'],
        'aes_q2' => ['answer' => '64', 'name' => 'AES Q2', 'era' => 'Modern Cryptography'],
        'aes_q3' => ['answer' => '12', 'name' => 'AES Q3', 'era' => 'Modern Cryptography'],
        'aes_boss' => ['answer' => 'CYB{15740D7A84CF9A98F3ADFEB1B2C48617FE23183D42F4D42C1B83EF27B2A1C5B5}', 'name' => 'AES Boss Challenge', 'era' => 'Modern Cryptography'],

        // Present Cryptography: add future tasks with 'era' => 'Present Cryptography'.
    ];

    public static function completedCount(): int
    {
        $statement = Database::connection()->prepare(
            'SELECT COUNT(*) FROM lab_progress WHERE user_id = :user_id AND is_completed = 1'
        );
        $statement->execute(['user_id' => Auth::userId()]);
        return (int)$statement->fetchColumn();
    }

    public static function completedTasks(string $eraName = self::DEFAULT_ERA_NAME): array
    {
        $statement = Database::connection()->prepare(
            'SELECT task_name FROM lab_progress
             WHERE user_id = :user_id AND era_name = :era_name AND is_completed = 1'
        );
        $statement->execute([
            'user_id' => Auth::userId(),
            'era_name' => $eraName,
        ]);
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function submitTask($taskId, $answer): string
    {
        if (!is_string($taskId) || !isset(self::TASKS[$taskId]) || !is_string($answer)) {
            return 'invalid';
        }

        $task = self::TASKS[$taskId];
        $eraName = $task['era'];
        if (strtoupper(trim($answer)) !== strtoupper($task['answer'])) {
            return 'incorrect';
        }

        $pdo = Database::connection();
        try {
            $pdo->beginTransaction();

            $find = $pdo->prepare(
                'SELECT id FROM lab_progress
                 WHERE user_id = :user_id AND era_name = :era_name AND task_name = :task_name
                 LIMIT 1'
            );
            $find->execute([
                'user_id' => Auth::userId(),
                'era_name' => $eraName,
                'task_name' => $task['name'],
            ]);

            if ($find->fetch()) {
                $save = $pdo->prepare(
                    'UPDATE lab_progress SET is_completed = 1
                     WHERE user_id = :user_id AND era_name = :era_name AND task_name = :task_name'
                );
            } else {
                $save = $pdo->prepare(
                    'INSERT INTO lab_progress (user_id, era_name, task_name, is_completed)
                     VALUES (:user_id, :era_name, :task_name, 1)'
                );
            }

            $save->execute([
                'user_id' => Auth::userId(),
                'era_name' => $eraName,
                'task_name' => $task['name'],
            ]);
            $pdo->commit();
            return 'success';
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Saving lab progress failed: ' . $exception->getMessage());
            return 'error';
        }
    }
}

Security::startSession();
