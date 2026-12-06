<?php
require '/var/www/inc/db.php';
const FLAG1 = 'HSD{un10n_schema_hunt3r}';
const FLAG2 = 'HSD{cr4ck_th3_h4sh_2025}';
$db = db('ctf');

// Flag gönderimi
$submit = '';
if (($_POST['flag'] ?? '') !== '') {
    $f = trim($_POST['flag']);
    if ($f === FLAG1)      { mark_solved(4); $submit = 'ok1'; }
    elseif ($f === FLAG2)  { mark_solved(5); $submit = 'ok2'; }
    else                   { $submit = 'bad'; }
}

page_open('Case 4 — Final CTF', 'HSD Member Directory', 'Case 4 &middot; <b>CTF</b>', true);

echo "<div class='goal'>İki flag saklı. Öğrendiğin tekniklerle bul ve aşağıya gönder. "
   . "İpucu yok &mdash; sınavı sensin.</div>";

// Flag durumu
$f1 = is_solved(4); $f2 = is_solved(5);
echo "<div class='card'><h3 style='margin:0 0 10px'>Flag durumu</h3>"
   . "<p style='margin:0'>Flag 1 &middot; " . ($f1 ? "<span class='badge ok'>&#10003; bulundu</span>" : "<span class='badge todo'>bekliyor</span>")
   . " &nbsp;&nbsp; Flag 2 (bonus) &middot; " . ($f2 ? "<span class='badge ok'>&#10003; bulundu</span>" : "<span class='badge todo'>bekliyor</span>") . "</p>";
if ($submit === 'ok1' || $submit === 'ok2')
    echo "<div class='alert ok' style='margin:12px 0 0'>Doğru flag! " . ($f1 && $f2 ? "Her ikisini de buldun &mdash; tebrikler." : "Diğerini de bul.") . "</div>";
elseif ($submit === 'bad')
    echo "<div class='alert err' style='margin:12px 0 0'>Bu flag kabul edilmedi.</div>";
echo "<form method='post' style='margin-top:12px'>"
   . "<label class='field'>Flag<input name='flag' placeholder='HSD{...}' autocomplete='off'></label>"
   . "<button type='submit'>Gönder</button></form></div>";

// Üye arama (zafiyetli uç nokta)
echo "<div class='card'><h3 style='margin:0 0 10px'>Üye ara</h3>"
   . "<p class='muted' style='margin:0 0 12px'>Dizin kaydı numarasıyla üye getirir.</p>"
   . "<form method='get'><label class='field'>Kayıt no"
   . "<input name='id' value='" . e($_GET['id'] ?? '') . "' placeholder='örn. 1' autocomplete='off'></label>"
   . "<button type='submit'>Getir</button></form>";

if (isset($_GET['id']) && $_GET['id'] !== '') {
    // VULNERABLE: numeric, tırnaksız. Hatalar bastırılı (error-based yok), sadece UNION.
    $id  = $_GET['id'];
    $res = @$db->query("SELECT id, name, title FROM members WHERE id=$id");
    if ($res && $res->num_rows) {
        echo "<table style='margin-top:14px'><thead><tr><th>#</th><th>Ad</th><th>Unvan</th></tr></thead><tbody>";
        while ($row = $res->fetch_row())
            echo "<tr><td>" . e($row[0]) . "</td><td>" . e($row[1]) . "</td><td>" . e($row[2]) . "</td></tr>";
        echo "</tbody></table>";
    } else {
        echo "<p class='muted' style='margin-top:14px'>Kayıt bulunamadı.</p>";
    }
}
echo "</div>";
echo "<p class='muted' style='margin-top:8px'>Personel girişi: <a href='login.php'>login.php</a></p>";
page_close();
