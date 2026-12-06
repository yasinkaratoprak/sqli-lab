<?php
require '/var/www/inc/db.php';
$db = db('case3');

page_open('Account Sign-up', 'Choose a username', 'Case 3 &middot; <b>Error-based</b>', true);
goal_banner("Kullanıcı-adı kontrolü ham DB hatasını ekrana basıyor. Admin parolasını <b>tek istekte</b> "
          . "hatanın içine düşür, sonra <a href='login.php'>giriş yap</a> ve tüm kullanıcıları sil.");

echo "<div class='card'>";
echo "<form method='get' autocomplete='off'>"
   . "<label class='field'>Username<input name='username' value='" . e($_GET['username'] ?? '') . "' placeholder='choose a username'></label>"
   . "<button type='submit'>Check availability</button></form>";

if (isset($_GET['username']) && $_GET['username'] !== '') {
    $u = $_GET['username'];
    // VULNERABLE (error-based): ham DB hatası ekrana basılıyor.
    $res = @$db->query("SELECT id FROM users WHERE username='$u'");
    if (!$res) {
        echo "<pre class='sqlerr' style='margin-top:12px'>Database error: " . e($db->error) . "</pre>";
    } elseif ($res->num_rows) {
        echo "<div class='alert err' style='margin-top:12px'>Username <b>" . e($u) . "</b> is already taken.</div>";
    } else {
        echo "<div class='alert ok' style='margin-top:12px'>Username <b>" . e($u) . "</b> is available.</div>";
    }
}
echo "</div>";
page_close();
