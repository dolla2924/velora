<?php
require 'includes/db.php';
$cols = $pdo->query('SHOW COLUMNS FROM orders')->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $c) {
    echo $c['Field'] . ' | ' . $c['Type'] . PHP_EOL;
}
?>
