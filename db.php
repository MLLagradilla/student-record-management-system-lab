<?php
// Shared setup: session, database connection, and helper functions.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Default settings for local XAMPP.
$config = [
    'host'    => 'localhost',
    'port'    => 3307,            // change to 3306 if your MySQL uses the default port
    'dbname'  => 'student_records_db',
    'user'    => 'root',
    'pass'    => '',
    'charset' => 'utf8mb4',
];

// On the live host, upload a config.php (see config.example.php) to override the
// settings above. config.php is listed in .gitignore so passwords never reach GitHub.
if (file_exists(__DIR__ . '/config.php')) {
    $config = array_merge($config, require __DIR__ . '/config.php');
}

$dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['dbname']};charset={$config['charset']}";
$user = $config['user'];
$pass = $config['pass'];


try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed. Please check db.php and make sure MySQL is running.');
}

// Allowed courses (shared by the add and edit forms)
$courses = [
    'Bachelor of Science in Computer Science',
    'Bachelor of Science in Information Technology',
    'Bachelor of Science in Psychology',
    'Bachelor of Science in Nursing',
];

// Escape output to prevent XSS
function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Validate an id received from the URL or a form. Returns a positive int or null.
function valid_id($value): ?int {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $id === false ? null : $id;
}

// One-time feedback messages that survive a redirect
function flash_set(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function flash_get(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// CSRF protection for state-changing POST requests
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
}
function csrf_valid(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string)$_POST['csrf_token']);
}

// Server-side validation shared by create.php and edit.php.
// Returns a list of error messages (empty list = valid).
function validate_student(array $d, array $allowedCourses): array {
    $errors = [];

    if ($d['student_number'] === '') {
        $errors[] = 'Student number is required.';
    } elseif (!preg_match('/^\d{4}-\d{5}$/', $d['student_number'])) {
        $errors[] = 'Student number must follow the format 2024-00001.';
    }

    foreach (['first_name' => 'First name', 'last_name' => 'Last name'] as $key => $label) {
        if ($d[$key] === '') {
            $errors[] = "$label is required.";
        } elseif (!preg_match("/^[\\p{L}\\s.'-]{2,50}$/u", $d[$key])) {
            $errors[] = "$label may only contain letters, spaces, and . ' - (2-50 characters).";
        }
    }

    if ($d['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($d['course'] === '') {
        $errors[] = 'Course is required.';
    } elseif (!in_array($d['course'], $allowedCourses, true)) {
        $errors[] = 'Please select a valid course.';
    }

    if ($d['year_level'] === '') {
        $errors[] = 'Year level is required.';
    } elseif (!ctype_digit($d['year_level']) || (int)$d['year_level'] < 1 || (int)$d['year_level'] > 4) {
        $errors[] = 'Year level must be a number from 1 to 4.';
    }

    if ($d['birthdate'] === '') {
        $errors[] = 'Birthdate is required.';
    } else {
        $dt = DateTime::createFromFormat('Y-m-d', $d['birthdate']);
        if (!$dt || $dt->format('Y-m-d') !== $d['birthdate']) {
            $errors[] = 'Birthdate must be a valid date.';
        } elseif ($dt > new DateTime('today')) {
            $errors[] = 'Birthdate cannot be in the future.';
        }
    }

    return $errors;
}
