<?php
require '/var/www/inc/db.php';
$db = db('ctf');
$err = ''; $secret = '';
if (isset($_POST['username'], $_POST['password'])) {
    // Prepared (bypass edilemez). Parola MD5'li saklı; düz parola MD5'lenip karşılaştırılır.
    $st = $db->prepare('SELECT username, secret FROM staff WHERE username=? AND pass_md5=MD5(?)');
    $st->bind_param('ss', $_POST['username'], $_POST['password']);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if ($row) { $secret = $row['secret']; }
    else      { $err = 'Geçersiz kullanıcı adı veya parola.'; }
}

page_open('HSD Staff Panel', 'Yetkili girişi', 'Case 4 &middot; <b>Staff login</b>', true);
if ($secret !== '') {
    echo "<div class='card'><div class='done'>Giriş başarılı. İkinci flag:<b>" . e($secret) . "</b></div>"
       . "<p class='muted' style='margin-top:12px'>Bu flag'i <a href='./'>CTF sayfasına</a> gönder.</p></div>";
} elseif ($secret === '' && isset($_POST['username']) && $err === '') {
    echo "<div class='card'><div class='alert info'>Giriş başarılı ama bu hesapta flag yok.</div></div>";
} else {
    login_card('Personel girişi', $err,
        'Parametreli sorgu &mdash; bypass işe yaramaz. Parolayı başka yoldan ele geçirmen gerekiyor.');
}
page_close();
