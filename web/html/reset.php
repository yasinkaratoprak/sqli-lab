<?php
require '/var/www/inc/db.php';
$db = db('lab');
if ($db->multi_query(file_get_contents('/var/www/sql/10-seed.sql'))) {
    do { if ($r = $db->store_result()) $r->free(); } while ($db->more_results() && $db->next_result());
}
session_destroy();
header('Location: /');
