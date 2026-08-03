<?php
// admin/print-order.php
require_once 'auth.php';
require_once '../includes/db.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    die("رقم الطلب غير صحيح.");
}

try {
    $stmt = $pdo->prepare("
        SELECT o.*, g.name AS gov_name 
        FROM `orders` o
        LEFT JOIN `shipping_governorates` g ON o.governorate_id = g.id
        WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        die("الطلب غير موجود.");
    }
} catch (PDOException $e) {
    die("خطأ: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قسيمة شحن طلب #<?php echo $order['id']; ?> | Velora</title>
    <style>
        * { box-sizing: border-box; font-family: 'Cairo', 'Segoe UI', Tahoma, sans-serif; margin: 0; padding: 0; }
        body { background: #fff; padding: 30px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; border: 2px solid #E6DFD5; padding: 30px; border-radius: 12px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #8C2D38; padding-bottom: 15px; margin-bottom: 25px; }
        .brand { font-size: 2rem; font-weight: bold; color: #8C2D38; }
        .order-title { font-size: 1.2rem; font-weight: bold; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .info-card { background: #FAF6F0; padding: 15px; border-radius: 8px; border: 1px solid #E6DFD5; }
        .info-card h3 { font-size: 1rem; color: #8C2D38; margin-bottom: 8px; border-bottom: 1px dashed #ccc; padding-bottom: 5px; }
        .info-card p { font-size: 0.95rem; line-height: 1.6; }
        .total-box { background: #8C2D38; color: #fff; text-align: center; padding: 15px; border-radius: 8px; margin-top: 20px; }
        .total-box h2 { font-size: 1.5rem; }
        
        /* إخفاء زر الطباعة أثناء عملية الطباعة الفعلية */
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .invoice-box { border: none; }
        }
        
        .print-btn { background: #8C2D38; color: #fff; border: none; padding: 10px 20px; font-size: 1rem; font-weight: bold; border-radius: 6px; cursor: pointer; margin-bottom: 20px; }
    </style>
</head>
<body>

<div style="text-align: center;" class="no-print">
    <button onclick="window.print()" class="print-btn">🖨️ طباعة قسيمة الشحن الآن</button>
</div>

<div class="invoice-box">
    <div class="header">
        <div class="brand">Velora</div>
        <div class="order-title">بوليصة شحن / طلب رقم #<?php echo $order['id']; ?></div>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3>بيانات العميل والشحن</h3>
            <p><strong>اسم العميل:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>رقم الهاتف:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
            <p><strong>المحافظة:</strong> <?php echo htmlspecialchars($order['gov_name']); ?></p>
            <p><strong>العنوان التفصيلي:</strong> <?php echo htmlspecialchars($order['address_details']); ?></p>
        </div>

        <div class="info-card">
            <h3>تفاصيل الطلب</h3>
            <p><strong>تاريخ الطلب:</strong> <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></p>
            <p><strong>حالة الطلب:</strong> <?php echo $order['status'] === 'pending' ? 'قيد الانتظار' : ($order['status'] === 'shipped' ? 'تم الشحن' : 'ملغي'); ?></p>
            <p><strong>طريقة الدفع:</strong> الدفع عند الاستلام</p>
        </div>
    </div>

    <div class="total-box">
        <p>المبلغ المطلوب تحصيله عند التسليم</p>
        <h2><?php echo number_format($order['total_amount'], 2); ?> ج.م</h2>
    </div>
</div>

<script>
    // فتح نافذة الطباعة تلقائياً عند فتح الصفحة
    window.onload = function() {
        // window.print();
    };
</script>

</body>
</html>