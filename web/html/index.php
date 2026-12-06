<?php
require '/var/www/inc/db.php';

$cases = [
    1 => ['t' => 'Internal Admin Portal', 'tech' => 'Auth Bypass',  'diff' => 'Easy',
          'd' => 'A staff login gate protects the user-management console. The authentication query trusts what you type.'],
    2 => ['t' => 'TechShop Catalog',      'tech' => 'UNION-based', 'diff' => 'Medium',
          'd' => 'A product storefront. The detail endpoint shares its database with the staff accounts table.'],
    3 => ['t' => 'Account Sign-up',       'tech' => 'Error-based', 'diff' => 'Hard',
          'd' => 'A username-availability check prints the raw database error — one request leaks the admin password.'],
    4 => ['t' => 'Final CTF',             'tech' => 'UNION · CTF', 'diff' => 'Capture the flag',
          'd' => 'No hints, no walkthrough. Find the injection yourself, enumerate the schema and capture two hidden flags.'],
];

shell_head('Challenges');
echo "<div class='wrap'>";
echo "<div class='page-head'><h1>SQL Injection Lab</h1>"
   . "<p>Three guided challenges, each vulnerable to a different class of SQL injection, plus a "
   . "final capture-the-flag. Reach the admin console and wipe the user table to clear the guided "
   . "cases; hunt down the hidden flags to finish.</p></div>";

echo "<div class='grid'>";
foreach ($cases as $i => $c) {
    $solved = is_solved($i);
    echo "<a class='chal' href='/case$i/'>"
       . "<div class='row'><h3>Case $i &middot; " . e($c['t']) . "</h3>"
       . ($solved ? "<span class='badge ok'>&#10003; Solved</span>" : "<span class='badge todo'>Unsolved</span>")
       . "</div>"
       . "<p>" . e($c['d']) . "</p>"
       . "<div class='tags'><span class='tag'>" . e($c['tech']) . "</span>"
       . "<span class='tag diff'>" . e($c['diff']) . "</span></div>"
       . "</a>";
}
echo "</div>";

$done = array_sum(array_map('is_solved', [1, 2, 3]));
$flags = (int)is_solved(4) + (int)is_solved(5);
echo "<p class='muted' style='margin-top:24px'>Cases: <b>$done / 3</b> solved &middot; "
   . "CTF flags: <b>$flags / 2</b> &middot; "
   . "<a href='/reset.php'>Reset lab</a> (restores all users and progress)</p>";
echo "</div>";
shell_foot();
