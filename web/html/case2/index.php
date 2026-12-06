<?php
require '/var/www/inc/db.php';
$db = db('case2');

page_open('TechShop Catalog', 'Browse our products', 'Case 2 &middot; <b>UNION-based</b>');
goal_banner("Leak the <b>admin</b> staff password from the catalog, then "
          . "<a href='login.php'>sign in to the staff panel</a> and delete all users.");

if (isset($_GET['id'])) {
    // VULNERABLE: numeric id concatenated into the query (3 columns: id, name, price).
    $id  = $_GET['id'];
    $res = $db->query("SELECT id, name, price FROM products WHERE id=$id");
    echo "<a class='back' href='./'>&larr; Back to catalog</a>";
    if ($res && $res->num_rows) {
        echo "<div class='card'>";
        while ($row = $res->fetch_row()) {
            echo "<div style='display:flex;justify-content:space-between;align-items:baseline;"
               . "padding:8px 0;border-bottom:1px solid var(--line)'>"
               . "<div><div style='font-size:12px;color:var(--muted)'>#" . e($row[0]) . "</div>"
               . "<div style='font-size:18px;font-weight:600'>" . e($row[1]) . "</div></div>"
               . "<div class='price' style='font-size:18px'>" . e($row[2]) . " &#8378;</div></div>";
        }
        echo "</div>";
    } else {
        echo "<div class='card'><p class='muted' style='margin:0'>Product not found.</p></div>";
    }
} else {
    $res = $db->query("SELECT id, name, price, category FROM products ORDER BY id");
    echo "<div class='shop'>";
    while ($res && $row = $res->fetch_assoc()) {
        echo "<a class='prod' href='?id=" . e($row['id']) . "'>"
           . "<div class='thumb'></div><div class='body'>"
           . "<div class='cat'>" . e($row['category']) . "</div>"
           . "<h4>" . e($row['name']) . "</h4>"
           . "<div class='price'>" . e($row['price']) . " &#8378;</div>"
           . "</div></a>";
    }
    echo "</div>";
}
page_close();
