<?php
require '/var/www/inc/db.php';
$key = 'case2_user';
if (isset($_GET['logout'])) { unset($_SESSION[$key]); header('Location: login.php'); exit; }
$err = isset($_POST['username'], $_POST['password']) ? safe_login(2) : '';

page_open('TechShop Staff Panel', 'Employees only', 'Case 2 &middot; <b>Staff login</b>', true);
if (!empty($_SESSION[$key])) {
    echo "<div class='card'>"; admin_panel(2); echo "</div>";
} else {
    login_card('Staff sign in', $err,
        'This login uses a parameterized query and cannot be bypassed &mdash; '
        . 'recover the real password from the <a href="./">catalog</a> first.');
}
page_close();
