<?php
require_once 'auth.php';
require_once '../includes/db.php';

try {
    $orders_stmt = $pdo->query("SELECT o.*, g.name AS gov_name FROM orders o LEFT JOIN shipping_governorates g ON o.governorate_id = g.id ORDER BY o.created_at DESC");
    $orders = $orders_stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
    $error_msg = 'تعذر تحميل الطلبات حالياً.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات | Velora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color:#8C2D38; --bg-color:#FAF6F0; --text-color:#2C2C2C; --text-muted:#7A7A7A; --border-color:#E6DFD5; --white:#FFFFFF; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg-color); color: var(--text-color); }
        .admin-header { background: var(--white); border-bottom: 1px solid var(--border-color); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .card { background: var(--white); border: 1px solid var(--border-color); border-radius: 18px; padding: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid var(--border-color); text-align: right; }
        th { background: #f8f4ee; }
        .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 0.8rem; font-weight: 700; }
        .badge-pending { background: #FFF3E0; color: #EF6C00; }
        .badge-shipped { background: #E8F5E9; color: #2E7D32; }
        .badge-cancelled { background: #FFEBEE; color: #C62828; }
    </style>
</head>
<body>
<header class="admin-header">
    <h1>الطلبات | Velora</h1>
    <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none; font-weight: 700;"><i class="fas fa-arrow-right"></i> العودة للوحة التحكم</a>
</header>
<div class="container">
    <div class="card">
        <h2>قائمة الطلبات</h2>
        <?php if (!empty($error_msg)): ?><p style="color:#C62828; margin-top:10px;"><?php echo htmlspecialchars($error_msg); ?></p><?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>الهاتف</th>
                    <th>المحافظة</th>
                    <th>الإجمالي</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo (int)$order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['phone']); ?></td>
                            <td><?php echo htmlspecialchars($order['gov_name'] ?? '-'); ?></td>
                            <td><?php echo number_format((float)$order['total_amount'], 2); ?> ج.م</td>
                            <td>
                                <?php
                                $status = $order['status'] ?? 'قيد المراجعة';
                                $status_class = in_array($status, ['تم الشحن', 'shipped'], true) ? 'badge-shipped' : (in_array($status, ['تم الإلغاء', 'cancelled'], true) ? 'badge-cancelled' : 'badge-pending');
                                $status_label = in_array($status, ['تم الشحن', 'shipped'], true) ? 'تم الشحن' : (in_array($status, ['تم الإلغاء', 'cancelled'], true) ? 'ملغي' : 'قيد الانتظار');
                                ?>
                                <span class="badge <?php echo $status_class; ?>"><?php echo $status_label; ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--text-muted);">لا توجد طلبات حالياً.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
