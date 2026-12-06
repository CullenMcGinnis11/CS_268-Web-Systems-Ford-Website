<?php
require_once __DIR__ . '/functions.php';

if (logged_in()) {
    header('Location: Account.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(post_value('username'));
    $password = post_value('password');
    $confirmation = post_value('confirm_password');

    if (!valid_csrf_token()) {
        $error = 'Your form expired. Please try again.';
    } elseif (!preg_match('/\A[A-Za-z0-9_]{3,50}\z/', $username)) {
        $error = 'Use 3-50 letters, numbers, or underscores for your username.';
    } elseif (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $error = 'Use a password of 8-72 bytes (8-72 characters for English text).';
    } elseif ($password !== $confirmation) {
        $error = 'The two passwords do not match.';
    } else {
        try {
            register_user($username, $password);
            $_SESSION['registered'] = true;
            header('Location: Login.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            if ((int) $e->getCode() === 1062) {
                $error = 'That username is already taken. Please choose another.';
            } else {
                error_log('Registration database error: ' . $e->getMessage());
                $error = 'Registration is temporarily unavailable. Please try again later.';
            }
        }
    }
}

$page_title = 'Create an account';
require __DIR__ . '/accountHeader.php';
?>
    <main class="account-main">
        <section class="car account-card" aria-labelledby="register-title">
            <h2 id="register-title">Sign up</h2>
            <p>Create your Ford Vehicle Showcase account.</p>

            <?php if ($error !== ''): ?>
                <p class="message error" role="alert"><?php echo escape_html($error); ?></p>
            <?php endif; ?>

            <form action="Register.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo escape_html(csrf_token()); ?>">

                <label for="username">Username:</label>
                <input type="text" id="username" name="username" minlength="3" maxlength="50"
                    pattern="[A-Za-z0-9_]{3,50}" value="<?php echo escape_html($username); ?>"
                    autocomplete="username" aria-describedby="username-help" required>
                <p class="small field-help" id="username-help">Use 3-50 letters, numbers, or underscores.</p>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" minlength="8" maxlength="72"
                    autocomplete="new-password" aria-describedby="password-help" required>
                <p class="small field-help" id="password-help">Use 8-72 characters. Non-English characters may use more space.</p>

                <label for="confirm-password">Confirm password:</label>
                <input type="password" id="confirm-password" name="confirm_password" minlength="8"
                    maxlength="72" autocomplete="new-password" required>

                <div class="form-buttons">
                    <input class="button" type="submit" value="Sign up">
                </div>
            </form>
            <p class="account-links">Already have an account? <a href="Login.php">Log in</a>.</p>
        </section>
    </main>
<?php require __DIR__ . '/accountFooter.php'; ?>
