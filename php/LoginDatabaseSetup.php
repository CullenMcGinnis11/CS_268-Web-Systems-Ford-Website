<html>
<head>

<title>Database2 Set Up</title>
</head>
<body>
<?php
$messages = [];
$error = '';
$conn = null;
$db_name = '';

try {
    if (!is_file(__DIR__ . '/config.php')) {
        throw new RuntimeException('Put this file in the same folder as config.php and Login.php.');
    }
    if (!class_exists('mysqli')) {
        throw new RuntimeException('The mysqli extension is required. Run this file through XAMPP Apache.');
    }

    $config = require __DIR__ . '/config.php';
    $servername = $config['servername'];
    $username = $config['username'];
    $password = $config['password'];
    $db_name = $config['db_name'];
    $port = $config['port'];

    // Connect to the MySQL server before selecting a database.
    // The database may not exist yet.
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    try {
        $conn = new mysqli($servername, $username, $password, '', $port);
    } catch (mysqli_sql_exception $e) {
        throw new RuntimeException('Connection failed: ' . $e->getMessage());
    }
    if (!$conn->set_charset('utf8mb4')) {
        throw new RuntimeException('Could not set the character set: ' . $conn->error);
    }
    $messages[] = 'Connected to MySQL successfully.';

    // Quote the database name from the configuration as an SQL identifier.
    $database_identifier = '`' . str_replace('`', '``', $db_name) . '`';
    $sql = 'CREATE DATABASE IF NOT EXISTS ' . $database_identifier
        . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';

    if ($conn->query($sql) !== true) {
        throw new RuntimeException('Error creating database: ' . $conn->error);
    }
    $messages[] = 'Database is ready: ' . $db_name;

    $sql = 'USE ' . $database_identifier;
    if ($conn->query($sql) !== true) {
        throw new RuntimeException('Error selecting database: ' . $conn->error);
    }
    $messages[] = 'Database selected successfully.';

    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY users_username_unique (username)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if ($conn->query($sql) !== true) {
        throw new RuntimeException('Error creating users table: ' . $conn->error);
    }

    $result = $conn->query('SELECT id, username, password, created_at FROM users LIMIT 0');
    if ($result === false) {
        throw new RuntimeException('The existing users table has an incompatible structure: ' . $conn->error);
    }
    $result->free();

    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'password'");
    if ($result === false) {
        throw new RuntimeException('Could not check the password column: ' . $conn->error);
    }
    $column = $result->fetch_assoc();
    $result->free();
    if (!preg_match('/\Avarchar\((\d+)\)\z/i', $column['Type'], $length) || (int) $length[1] < 255) {
        throw new RuntimeException('The existing users.password column must be VARCHAR(255) or larger. Existing data has been kept.');
    }
    $messages[] = 'Users table is ready.';
} catch (Throwable $e) {
    http_response_code(500);
    $error = $e->getMessage();
} finally {
    if ($conn instanceof mysqli && !$conn->connect_errno) {
        $conn->close();
    }
}

function setup_escape($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Database Setup</title>
    <style>
        body { margin: 30px auto; padding: 0 20px; max-width: 720px; font-family: Arial, sans-serif; line-height: 1.6; color: #203545; }
        h1, a { color: #15394f; }
        .success { background: #edf7ee; color: #23502c; padding: 12px; }
        .error { background: #fff2f2; color: #8b2020; padding: 12px; overflow-wrap: anywhere; }
    </style>
</head>
<body>
    <h1>Login Database Setup</h1>
    <?php foreach ($messages as $message): ?>
        <p><?php echo setup_escape($message); ?></p>
    <?php endforeach; ?>

    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?php echo setup_escape($error); ?></p>
        <p>Check that MySQL is running and that the host, username, password, and port in config.php are correct.</p>
        <p>If a table structure error is shown, compare the existing users table with database.sql. Existing records have been kept.</p>
    <?php else: ?>
        <p class="success" role="status">Database and users table setup completed successfully.</p>
        <p>No sample account was added. <a href="Register.php">Create your account</a>, then <a href="Login.php">log in</a>.</p>
        <p>Running this file again keeps existing accounts.</p>
    <?php endif; ?>
</body>
</html>
