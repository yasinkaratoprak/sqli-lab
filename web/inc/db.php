<?php
mysqli_report(MYSQLI_REPORT_OFF);
session_start();

const BRAND = 'Hacksfy';

function db(string $name): mysqli {
    static $conns = [];
    if (isset($conns[$name])) return $conns[$name];
    $c = @new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASS'), $name);
    if ($c->connect_errno) { http_response_code(503); die('Database not ready yet, refresh in a few seconds.'); }
    $c->set_charset('utf8mb4');
    return $conns[$name] = $c;
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function is_solved(int $case): bool {
    $r = db('lab')->query('SELECT solved FROM challenges WHERE id=' . $case);
    $row = $r ? $r->fetch_assoc() : null;
    return $row && $row['solved'];
}

function mark_solved(int $case): void {
    db('lab')->query('UPDATE challenges SET solved=1 WHERE id=' . $case);
}

/* ---------- Layout ---------- */

function shell_head(string $title, string $crumb = ''): void {
    echo "<!doctype html><html lang='en'><head><meta charset='utf-8'>"
       . "<meta name='viewport' content='width=device-width, initial-scale=1'>"
       . "<title>" . e($title) . " &middot; " . BRAND . "</title>"
       . "<link rel='stylesheet' href='/style.css'></head><body>"
       . "<nav class='nav'><div class='nav-in'>"
       . "<a class='brand' href='/'><span class='logo'></span>" . BRAND . " <small>Security Training</small></a>"
       . "<span class='sep'></span>";
    if ($crumb) echo "<span class='crumb'>" . $crumb . "</span>";
    echo "</div></nav>";
}

function shell_foot(): void {
    echo "<footer class='foot'>" . BRAND . " Security Training &middot; authorized lab environment &mdash; local use only. "
       . "<a href='/reset.php'>Reset lab</a></footer></body></html>";
}

function page_open(string $title, string $subtitle = '', string $crumb = '', bool $narrow = false): void {
    shell_head($title, $crumb);
    echo "<div class='wrap" . ($narrow ? ' narrow' : '') . "'>";
    echo "<a class='back' href='/'>&larr; All challenges</a>";
    echo "<div class='page-head'><h1>" . e($title) . "</h1>";
    if ($subtitle) echo "<p>" . e($subtitle) . "</p>";
    echo "</div>";
}

function page_close(): void { echo "</div>"; shell_foot(); }

function goal_banner(string $html): void { echo "<div class='goal'>" . $html . "</div>"; }

function login_card(string $title, string $err = '', string $note = ''): void {
    echo "<div class='card'>";
    if ($err)  echo "<div class='alert err'>" . e($err) . "</div>";
    if ($note) echo "<div class='alert info'>" . $note . "</div>";
    echo "<form method='post' autocomplete='off'>"
       . "<label class='field'>Username<input name='username' placeholder='e.g. admin'></label>"
       . "<label class='field'>Password<input name='password' type='password' placeholder='••••••••'></label>"
       . "<button type='submit'>Sign in</button></form></div>";
}

/* Authenticated admin panel shared by all three cases */
function admin_panel(int $case): void {
    $key = 'case' . $case . '_user';
    $db  = db('case' . $case);
    $user = $_SESSION[$key];

    if (($_POST['action'] ?? '') === 'delete' && $user === 'admin') {
        $db->query('DELETE FROM users');
        mark_solved($case);
        unset($_SESSION[$key]);
        echo "<div class='done'>All user accounts have been deleted."
           . "<b>&#10003; Challenge " . $case . " completed!</b></div>";
        return;
    }

    $initial = strtoupper(substr($user, 0, 1));
    echo "<div class='userbar'><span class='who'><span class='avatar'>" . e($initial) . "</span>"
       . "Signed in as <b>" . e($user) . "</b></span>"
       . "<a class='btn ghost' href='?logout=1'>Sign out</a></div>";

    if ($user !== 'admin') {
        echo "<div class='alert err'>Your account does not have administrator privileges. "
           . "User management is restricted to <b>admin</b>.</div>";
        return;
    }

    echo "<h3 style='margin:0 0 10px'>User accounts</h3>";
    echo "<table><thead><tr><th>ID</th><th>Username</th></tr></thead><tbody>";
    $r = $db->query('SELECT id, username FROM users ORDER BY id');
    while ($r && $row = $r->fetch_assoc())
        echo "<tr><td>" . e($row['id']) . "</td><td>" . e($row['username']) . "</td></tr>";
    echo "</tbody></table>";

    echo "<div class='danger-zone'><h3>Danger zone</h3>"
       . "<p>This permanently removes every user account from the database.</p>"
       . "<form method='post'><input type='hidden' name='action' value='delete'>"
       . "<button class='danger' type='submit'>Delete all users</button></form></div>";
}

/* Secure (prepared) login used by case 2 & 3 staff panels */
function safe_login(int $case): string {
    $key = 'case' . $case . '_user';
    $st = db('case' . $case)->prepare('SELECT username FROM users WHERE username=? AND password=?');
    $st->bind_param('ss', $_POST['username'], $_POST['password']);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if ($row) { $_SESSION[$key] = $row['username']; header('Location: login.php'); exit; }
    return 'Invalid username or password.';
}
