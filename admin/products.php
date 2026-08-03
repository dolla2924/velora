<?php
// admin/products.php
require_once 'auth.php';
require_once '../includes/db.php';

// معالجة حذف منتج
if (isset($_GET['delete'])) {
    $p_id = (int)$_GET['delete'];
    try {
        // حذف الصور أولاً لارتباطها بجدول الصور (Foreign Key)
        $del_imgs = $pdo->prepare("DELETE FROM `product_images` WHERE `product_id` = ?");
        $del_imgs->execute([$p_id]);

        // ثم حذف المنتج نفسه
        $del_prod = $pdo->prepare("DELETE FROM `products` WHERE `id` = ?");
        $del_prod->execute([$p_id]);
        
        $success_msg = "تم حذف المنتج بنجاح!";
    } catch (PDOException $e) {
        $error_msg = "فشل حذف المنتج: " . $e->getMessage();
    }
}

// جلب كل المنتجات
try {
    $stmt = $pdo->query("SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image FROM products p ORDER BY p.id DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    die("خطأ في جلب المنتجات: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المنتجات | Velora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8C2D38;
            --bg-color: #FAF6F0;
            --text-color: #2C2C2C;
            --text-muted: #7A7A7A;
            --border-color: #E6DFD5;
            --white: #FFFFFF;
            --danger: #C62828;
            --success: #2E7D32;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); }
        .admin-header { background: var(--white); border-bottom: 1px solid var(--border-color); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .admin-header h1 { font-size: 1.5rem; color: var(--primary-color); font-weight: 800; }
        .logout-btn { color: var(--danger); text-decoration: none; font-weight: bold; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        /* شريط التنقل */
        .nav-tabs { display: flex; gap: 15px; margin-bottom: 30px; }
        .nav-btn { text-decoration: none; padding: 12px 20px; border-radius: 10px; font-weight: bold; font-size: 0.95rem; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-filled { background: var(--primary-color); color: var(--white); border: none; }
        .btn-outline { background: var(--white); color: var(--primary-color); border: 1px solid var(--primary-color); }
        .btn-outline:hover, .btn-filled:hover { opacity: 0.9; }

        .add-new-btn { background-color: var(--success); color: var(--white); margin-right: auto; }

        /* التنبيهات */
        .alert { padding: 15px 20px; border-radius: 10px; margin-bottom: 30px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #E8F5E9; color: var(--success); border: 1px solid #C8E6C9; }
        .alert-error { background: #FFF5F5; color: var(--danger); border: 1px solid #F5C2C2; }

        /* جدول المنتجات */
        .products-box { background: var(--white); border: 1px solid var(--border-color); border-radius: 20px; padding: 30px; overflow-x: auto; }
        .products-table { width: 100%; border-collapse: collapse; text-align: right; min-width: 800px; }
        .products-table th { background-color: var(--bg-color); padding: 15px; font-weight: 700; border-bottom: 2px solid var(--border-color); }
        .products-table td { padding: 15px; border-bottom: 1px solid var(--border-color); font-size: 0.95rem; vertical-align: middle; }
        
        .prod-img { width: 60px; height: 60px; border-radius: 8px; border: 1px solid var(--border-color); object-fit: contain; background: #FFF; padding: 3px; }
        .action-btns { display: flex; gap: 10px; }
        .btn-action { padding: 8px 12px; border-radius: 8px; font-size: 0.85rem; font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
        .btn-edit { background: #E3F2FD; color: #1565C0; }
        .btn-delete { background: #FFEBEE; color: var(--danger); }
    </style>
</head>
<body>

<header class="admin-header">
    <h1>إدارة المنتجات <i class="fas fa-boxes"></i></h1>
    <div>
        <a href="logout.php" class="logout-btn">تسجيل الخروج <i class="fas fa-sign-out-alt"></i></a>
    </div>
</header>

<div class="container">
    
    <?php if(isset($success_msg)): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div>
    <?php endif; ?>
    <?php if(isset($error_msg)): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?></div>
    <?php endif; ?>

    <!-- شريط التنقل العلوي -->
    <div class="nav-tabs">
        <a href="dashboard.php" class="nav-btn btn-outline"><i class="fas fa-shopping-cart"></i> إدارة الطلبات</a>
        <a href="products.php" class="nav-btn btn-filled"><i class="fas fa-boxes"></i> إدارة المنتجات</a>
        <a href="product-form.php" class="nav-btn add-new-btn"><i class="fas fa-plus"></i> إضافة منتج جديد</a>
    </div>

    <!-- جدول عرض المنتجات -->
    <div class="products-box">
        <table class="products-table">
            <thead>
                <tr>
                    <th>الصورة</th>
                    <th>اسم المنتج</th>
                    <th>السعر</th>
                    <th>الوصف</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td>
                                <img src="../<?php echo htmlspecialchars($prod['main_image'] ?: 'assets/images/default-product.svg'); ?>" alt="" class="prod-img" onerror="this.onerror=null; this.src='../assets/images/default-product.svg';">
                            </td>
                            <td><strong style="font-family: sans-serif;"><?php echo htmlspecialchars($prod['name']); ?></strong></td>
                            <td><strong style="color: var(--primary-color);"><?php echo number_format($prod['price'], 2); ?> ج.م</strong></td>
                            <td><span style="font-size: 0.85rem; color: var(--text-muted); display: block; max-width: 400px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($prod['description']); ?></span></td>
                            <td>
                                <div class="action-btns">
                                    <a href="product-form.php?id=<?php echo $prod['id']; ?>" class="btn-action btn-edit"><i class="fas fa-edit"></i> تعديل</a>
                                    <a href="products.php?delete=<?php echo $prod['id']; ?>" class="btn-action btn-delete" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذا المنتج؟')"><i class="fas fa-trash-alt"></i> حذف</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:var(--text-muted);">لا توجد منتجات معروضة حالياً. اضغط على إضافة منتج جديد لبناء متجرك.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html> 