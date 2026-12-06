<?php
require '/var/www/inc/db.php';
$key = 'case1_user';

if (isset($_GET['logout'])) { unset($_SESSION[$key]); header('Location: ./'); exit; }

$err = '';
if (isset($_POST['username'], $_POST['password'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];
    // VULNERABLE: user input concatenated straight into the query.
    $sql = "SELECT username FROM users WHERE username='$u' AND password='$p'";
    $res = db('case1')->query($sql);
    if ($res && ($row = $res->fetch_assoc())) {
        $_SESSION[$key] = $row['username'];
        header('Location: ./'); exit;
    }
    $err = 'Invalid username or password.';
}

page_open('Internal Admin Portal', 'Staff authentication required', 'Case 1 &middot; <b>Auth Bypass</b>', true);

if (!empty($_SESSION[$key])) {
    echo "<div class='card'>";
    admin_panel(1);
    echo "</div>";
} else {
    goal_banner("Sign in as <b>admin</b> without the password, then delete all users.");
    login_card('Sign in', $err);
}
page_close();
