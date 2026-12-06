Ford Website - Login Setup Guide
===============================

1. Run the project with XAMPP on Windows

1) Extract fordwebsite.zip and copy the fordwebsite folder into XAMPP's htdocs folder.
   The homepage should be at C:\xampp\htdocs\fordwebsite\index.html.

2) Open the XAMPP Control Panel and start Apache and MySQL.
   The login code requires PHP 7.4 or later and the mysqli extension.

3) Open http://localhost/phpmyadmin/ in your browser.
   Select Import, choose sql/database.sql from the fordwebsite folder, and click Go.
   The SQL file creates the user_system database and its users table.
   It does not delete an existing database or table.

4) Check php/config.php. It contains these local XAMPP settings:
       servername = 127.0.0.1 (this computer)
       username   = root
       password   = an empty string
       db_name    = user_system
       port       = 3306
   Update this file if your database username, password, or port is different.

5) Open http://localhost/fordwebsite/php/login.php.
   Select "Click here to sign up" and create an account.
   Registration returns you to the login page. Enter your new credentials
   and click "Log in" to open account.php. Use "Log out" to end the session.
   There is no preset account: register first.
   Passwords must contain 8-72 bytes. For English letters, numbers, and other
   ASCII characters, one character uses one byte.

6) Open the original homepage at http://localhost/fordwebsite/homepage.html.
   Every existing page now has a FORD Login link in its navigation bar.
   If you rename the project folder, replace fordwebsite in the URLs with its new name.

PHP files must be opened through http://localhost/... with Apache running.
Double-clicking a PHP file, using file:/// URLs, or using a static Live Server
will not run the PHP login code.
If Apache uses port 8080, use http://localhost:8080/fordwebsite/php/login.php instead.


2. How the files match the classroom example

login.php
    Displays Username, Password, Log in, and the register.php link.
    Uses form action="login.php" method="post", as shown in class.
    Reads the username and password from the submitted POST form.
    Checks input only for POST requests and displays errors for empty fields.
    Calls check_user($username, $password), saves the authenticated user in
    the session, and redirects to account.php after a successful login.
    PHP processing happens before HTML output so redirects can work.

functions.php
    connect_database() connects to MySQL using mysqli.
    check_user() queries users by username, then verifies the password.
    register_user() inserts a new account into users.
    Other helper functions handle HTML escaping and form tokens.

config.php
    Stores the database connection settings.
    The user_system database and users table match the classroom example.

register.php
    Creates accounts and checks username format, password length,
    duplicate usernames, and password confirmation.

account.php / logout.php
    Display the signed-in account and handle logout.
    Visiting account.php without a valid login redirects to login.php.

accountheader.php / accountfooter.php / logincss.css
    Share the navigation, footer, and styling across the account pages.
    The login pages reuse the original website's blue colors.

database.sql
    Creates the users table with id, username, password, and created_at.

The completed version also uses:
    - SQL placeholders (?) and bind_param() instead of inserting form input
      directly into SQL commands.
    - password_hash() when registering and password_verify() when logging in.
    - A new session ID after login and session/cookie removal at logout.
    - HTML escaping before displaying submitted values.
    - Session tokens to validate POST forms.


3. Project scope and original assets

The existing vehicle pages and order form remain publicly accessible.
This update adds account authentication and a protected account page.
Selecting FORD Login while already signed in opens your account page.

PHP pages and helpers are in php/. Stylesheets, scripts, and vehicle photos are
in css/, js/, and images/. The separate order database can be initialized on a
fresh installation at http://localhost/fordwebsite/php/databasesetup.php.

4. Troubleshooting

PHP source is displayed, or the browser downloads a PHP file:
    Start Apache and open the project through its localhost URL.

"Login is temporarily unavailable" or "Registration is temporarily unavailable":
    Check that MySQL is running, database.sql has been imported, and config.php
    contains the correct settings. Apache's error log records database details.

"Your form expired":
    Refresh the page and try again. Allow session cookies for this site.

An existing user_system.users table does not work:
    CREATE TABLE IF NOT EXISTS does not update existing table structures.
    Check that the table matches database.sql and that its password column
    is VARCHAR(255). Plain-text passwords from earlier classroom exercises
    cannot be used by this version; create a new account through register.php.
    Back up existing classroom data before changing a table.
