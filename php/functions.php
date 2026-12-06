<?php
// Start the session before any HTML is sent to the browser.
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();
header('Cache-Control: no-store');

// Connect to the account database using the local settings.
function connect_database()
{
    $config = require __DIR__ . '/config.php';
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli(
        $config['servername'],
        $config['username'],
        $config['password'],
        $config['db_name'],
        $config['port']
    );
    $conn->set_charset('utf8mb4');
    return $conn;
}

// Same purpose as check_user() on the board: look up and verify one user.
// Return the user on success, or null when the credentials do not match.
function check_user($username_input, $password_input)
{
    $conn = connect_database();

    // The ? keeps user input separate from the SQL command.
    $sql = 'SELECT id, username, password FROM users WHERE username = ? LIMIT 1';
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username_input);
    $stmt->execute();
    $stmt->bind_result($id, $username, $password_hash);
    $found = $stmt->fetch();
    $stmt->close();
    $conn->close();

    if ($found && password_verify($password_input, $password_hash)) {
        return ['id' => $id, 'username' => $username];
    }
    return null;
}

// Create a user with a hashed password.
function register_user($username_input, $password_input)
{
    $conn = connect_database();
    // Store a password hash, rather than the original password.
    $password_hash = password_hash($password_input, PASSWORD_BCRYPT);
    $stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
    $stmt->bind_param('ss', $username_input, $password_hash);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Accept text fields only, including when a request bypasses the HTML form.
function post_value($name)
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

// Escape text before displaying it in HTML.
function escape_html($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Each form carries a token tied to this browser's session.
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Check the submitted token against the current session.
function valid_csrf_token()
{
    return isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], post_value('csrf_token'));
}

// Check whether this session belongs to a signed-in user.
function logged_in()
{
    return isset($_SESSION['user_id'], $_SESSION['username']);
}
