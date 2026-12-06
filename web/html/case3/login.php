<?php
require '/var/www/inc/db.php';
$key = 'case3_user';
if (isset($_GET['logout'])) { unset($_SESSION[$key]); header('Location: login.php'); exit; }
$err = isset($_POST['username'], $_POST['password']) ? safe_login(3) : '';

page_open('Account Login', 'Sign in to your account', 'Case 3 &middot; <b>Login</b>', true);
if (!empty($_SESSION[$key])) {
    echo "<div class='card'>"; admin_panel(3); echo "</div>";
} else {
    login_card('Sign in', $err,
        'This login is parameterized and safe &mdash; '
        . 'recover the admin password from the <a href="./">sign-up page</a> first.');
}
page_close();
