<?php
require_once __DIR__ . '/functions.php';

// A direct visit is allowed only after a successful login.
if (!logged_in()) {
    header('Location: login.php');
    exit;
}

$page_title = 'My account';
require __DIR__ . '/accountheader.php';
?>
    <main class="account-main">
        <section class="car account-card" aria-labelledby="account-title">
            <h2 id="account-title">Welcome, <?php echo escape_html($_SESSION['username']); ?>!</h2>
            <p class="message success" role="status">You are logged in.</p>
            <p>Explore the Ford vehicle categories or try the sample order form.</p>
            <p><a class="button" href="../homepage.html">Browse vehicles</a></p>
            <p><a href="../orderingform.html">Open the sample order form</a></p>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo escape_html(csrf_token()); ?>">
                <div class="form-buttons">
                    <button class="button" type="submit">Log out</button>
                </div>
            </form>
        </section>
    </main>
<?php require __DIR__ . '/accountfooter.php'; ?>
