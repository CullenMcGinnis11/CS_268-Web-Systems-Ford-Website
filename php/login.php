<?php
require_once __DIR__ . '/functions.php';

if (logged_in()) {
    header('Location: account.php');
    exit;
}

$error = '';
$username = '';
$registered = !empty($_SESSION['registered']);
unset($_SESSION['registered']);

// Process the form only after the user submits it with POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(post_value('username'));
    $password = post_value('password');

    if (!valid_csrf_token()) {
        $error = 'Your form expired. Please try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } elseif (strlen($username) > 50 || strlen($password) > 72) {
        $error = 'Incorrect username or password.';
    } else {
        try {
            $user = check_user($username, $password);
            if ($user !== null) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                unset($_SESSION['csrf_token']);
                header('Location: account.php');
                exit;
            }
            $error = 'Incorrect username or password.';
        } catch (mysqli_sql_exception $e) {
            error_log('Login database error: ' . $e->getMessage());
            $error = 'Login is temporarily unavailable. Please try again later.';
        }
    }
}

$page_title = 'Log in';
require __DIR__ . '/accountheader.php';
?>
    <main class="account-main">
        <section class="car account-card" aria-labelledby="welcome-title">
            <h2 id="welcome-title">Welcome back!</h2>
            <p>Log in to your Ford Vehicle Showcase account.</p>

            <?php if ($registered): ?>
                <p class="message success" role="status">Account created. You can now log in.</p>
            <?php endif; ?>
            <?php if ($error !== ''): ?>
                <p class="message error" role="alert"><?php echo escape_html($error); ?></p>
            <?php endif; ?>

            <!-- Same field names and POST method as the classroom example. -->
            <form action="login.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo escape_html(csrf_token()); ?>">

                <label for="username">Username:</label>
                <input type="text" id="username" name="username" maxlength="50"
                    value="<?php echo escape_html($username); ?>" autocomplete="username" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" maxlength="72"
                    autocomplete="current-password" required>

                <div class="form-buttons">
                    <input class="button" type="submit" value="Log in">
                </div>
            </form>

            <p class="account-links">Don't have an account? <a href="register.php">Click here to sign up</a>.</p>
            <p class="account-links"><a href="../homepage.html">Back to home</a></p>
        </section>
    </main>
<?php require __DIR__ . '/accountfooter.php'; ?>
