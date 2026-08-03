<?php
// admin/dashboard.php
require_once 'auth.php';
require_once '../includes/db.php';

// معالجة تغيير الحالة (تأكيد الشحن / إلغاء)
if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];

    $status_map = [
        'pending' => 'قيد المراجعة',
        'shipped' => 'تم الشحن',
        'cancelled' => 'تم الإلغاء',
        'قيد المراجعة' => 'قيد المراجعة',
        'تم الشحن' => 'تم الشحن',
        'تم الإلغاء' => 'تم الإلغاء',
    ];

    $normalized_status = $status_map[$new_status] ?? null;
    if ($normalized_status) {
        try {
            $update_stmt = $pdo->prepare("UPDATE `orders` SET `status` = ? WHERE `id` = ?");
            $update_stmt->execute([$normalized_status, $order_id]);
            $success_alert = "تم تحديث حالة الطلب رقم #$order_id بنجاح!";
        } catch (PDOException $e) {
            $error_alert = "فشل التحديث: " . $e->getMessage();
        }
    }
}

// التبويب النشط (طلبات جديدة pending أو مشحونة shipped)
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'pending';

try {
    // إحصائيات عداد الطلبات
    $total_orders = $pdo->query("SELECT COUNT(*) FROM `orders`")->fetchColumn();
    $pending_orders_count = $pdo->query("SELECT COUNT(*) FROM `orders` WHERE `status` IN ('pending', 'قيد المراجعة')")->fetchColumn();
    $shipped_orders_count = $pdo->query("SELECT COUNT(*) FROM `orders` WHERE `status` IN ('shipped', 'تم الشحن')")->fetchColumn();
    $total_revenue = $pdo->query("SELECT SUM(total_amount) FROM `orders` WHERE `status` NOT IN ('cancelled', 'تم الإلغاء')")->fetchColumn() ?: 0.00;

    // جلب الطلبات حسب التبويب المختار
    $status_filter = $tab === 'shipped'
        ? "o.status IN ('shipped', 'تم الشحن')"
        : "o.status IN ('pending', 'قيد المراجعة')";

    $orders_query = "
        SELECT o.*, g.name AS gov_name 
        FROM `orders` o
        LEFT JOIN `shipping_governorates` g ON o.governorate_id = g.id
        WHERE $status_filter
        ORDER BY o.created_at DESC
    ";
    $orders_stmt = $pdo->prepare($orders_query);
    $orders_stmt->execute();
    $orders = $orders_stmt->fetchAll();

} catch (PDOException $e) {
    die("خطأ في جلب البيانات: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | Velora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8C2D38;
            --primary-light: #FAF2F3;
            --bg-color: #FAF6F0;
            --text-color: #2C2C2C;
            --text-muted: #7A7A7A;
            --border-color: #E6DFD5;
            --white: #FFFFFF;
            --success: #2E7D32;
            --warning: #EF6C00;
            --danger: #C62828;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); }
        
        .admin-header { background: var(--white); border-bottom: 1px solid var(--border-color); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .admin-header h1 { font-size: 1.5rem; color: var(--primary-color); font-weight: 800; }
        .logout-btn { color: var(--danger); text-decoration: none; font-weight: bold; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }

        .nav-tabs { display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap; }
        .nav-btn { text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: bold; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-filled { background: var(--primary-color); color: var(--white); }
        .btn-outline { background: var(--white); color: var(--primary-color); border: 1px solid var(--primary-color); }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--white); border: 1px solid var(--border-color); border-radius: 16px; padding: 20px; display: flex; align-items: center; gap: 15px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; justify-content: center; align-items: center; font-size: 1.5rem; }
        .stat-info h3 { font-size: 1.5rem; font-weight: 800; }
        .stat-info p { color: var(--text-muted); font-size: 0.85rem; }

        .alert { padding: 15px 20px; border-radius: 10px; margin-bottom: 25px; font-weight: 600; }
        .alert-success { background: #E8F5E9; color: var(--success); border: 1px solid #C8E6C9; }

        /* تبويبات الطلبات */
        .orders-subtabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px; }
        .tab-item { text-decoration: none; padding: 8px 16px; border-radius: 8px; font-weight: bold; color: var(--text-muted); background: var(--white); border: 1px solid var(--border-color); }
        .tab-item.active { background: var(--primary-color); color: var(--white); border-color: var(--primary-color); }

        .orders-box { background: var(--white); border: 1px solid var(--border-color); border-radius: 20px; padding: 25px; overflow-x: auto; }
        .orders-table { width: 100%; border-collapse: collapse; text-align: right; min-width: 800px; }
        .orders-table th { background-color: var(--bg-color); padding: 12px 15px; font-weight: 700; border-bottom: 2px solid var(--border-color); }
        .orders-table td { padding: 14px 15px; border-bottom: 1px solid var(--border-color); font-size: 0.95rem; vertical-align: middle; }
        
        .btn-confirm { background-color: var(--success); color: white; border: none; padding: 7px 12px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 0.85rem; }
        .btn-confirm:hover { opacity: 0.9; }
        .btn-print { background-color: #1976D2; color: white; text-decoration: none; padding: 7px 12px; border-radius: 6px; font-weight: bold; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 5px; }
    </style>
</head>
<body>

<header class="admin-header">
    <h1>لوحة تحكم Velora <i class="fas fa-crown"></i></h1>
    <div>
        <a href="logout.php" class="logout-btn">تسجيل الخروج <i class="fas fa-sign-out-alt"></i></a>
    </div>
</header>

<div class="container">
    
    <?php if(isset($success_alert)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_alert; ?></div>
    <?php endif; ?>

    <!-- التنقل الرئيسي -->
    <div class="nav-tabs">
        <a href="dashboard.php" class="nav-btn btn-filled"><i class="fas fa-shopping-cart"></i> إدارة الطلبات</a>
        <a href="products.php" class="nav-btn btn-outline"><i class="fas fa-boxes"></i> إدارة المنتجات</a>
    </div>

    <!-- الإحصائيات -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #E8F5E9; color: var(--success);"><i class="fas fa-wallet"></i></div>
            <div class="stat-info">
                <h3><?php echo number_format($total_revenue, 2); ?> ج.م</h3>
                <p>إجمالي الأرباح</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #FFF3E0; color: var(--warning);"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <h3><?php echo $pending_orders_count; ?></h3>
                <p>طلبات جديدة قيد الانتظار</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background-color: #E3F2FD; color: #1565C0;"><i class="fas fa-shipping-fast"></i></div>
            <div class="stat-info">
                <h3><?php echo $shipped_orders_count; ?></h3>
                <p>طلبات تم شحنها</p>
            </div>
        </div>
    </div>

    <!-- جدول الطلبات -->
    <div class="orders-box">
        
        <!-- تبويبات الطلبات الجديدة / المشحونة -->
        <div class="orders-subtabs">
            <a href="dashboard.php?tab=pending" class="tab-item <?php echo $tab === 'pending' ? 'active' : ''; ?>">
                <i class="fas fa-box-open"></i> الطلبات الجديدة (<?php echo $pending_orders_count; ?>)
            </a>
            <a href="dashboard.php?tab=shipped" class="tab-item <?php echo $tab === 'shipped' ? 'active' : ''; ?>">
                <i class="fas fa-truck"></i> الطلبات المشحونة (<?php echo $shipped_orders_count; ?>)
            </a>
        </div>

        <table class="orders-table">
            <thead>
                <tr>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>رقم الهاتف</th>
                    <th>المحافظة والعنوان</th>
                    <th>المبلغ</th>
                    <th>التاريخ</th>
                    <th>العمليات وتأكيد الشحن</th>
                    <th>الطباعة</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td><span style="font-family: monospace;"><?php echo htmlspecialchars($order['phone']); ?></span></td>
                            <td>
                                <strong><?php echo htmlspecialchars($order['gov_name']); ?></strong><br>
                                <span style="font-size:0.85rem; color:var(--text-muted);"><?php echo htmlspecialchars($order['address_details']); ?></span>
                            </td>
                            <td><strong style="color:var(--primary-color);"><?php echo number_format($order['total_amount'], 2); ?> ج.م</strong></td>
                            <td style="font-size:0.85rem;"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <?php $order_status = $order['status'] ?? 'قيد المراجعة'; ?>
                                <?php if (in_array($order_status, ['pending', 'قيد المراجعة'], true)): ?>
                                    <form method="POST" action="dashboard.php?tab=<?php echo $tab; ?>" style="display:inline-block;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="status" value="shipped">
                                        <button type="submit" name="update_status" class="btn-confirm">
                                            <i class="fas fa-check-circle"></i> تأكيد ونقل للمشحونات
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:var(--success); font-weight:bold;"><i class="fas fa-truck"></i> <?php echo $order_status === 'تم الشحن' ? 'تم الشحن' : htmlspecialchars($order_status); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="print-order.php?id=<?php echo $order['id']; ?>" target="_blank" class="btn-print">
                                    <i class="fas fa-print"></i> طباعة
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align:center; color:var(--text-muted); padding: 30px;">
                            لا توجد طلبات في هذا القسم حالياً.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>