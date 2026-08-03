<?php
require 'includes/db.php';
$stmt = $pdo->query('SELECT id, customer_name, status, created_at FROM orders ORDER BY id DESC LIMIT 10');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$rows) {
    echo "NO_ROWS";
} else {
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
}
?>
