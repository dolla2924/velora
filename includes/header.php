<?php
// تضمين ملف قاعدة البيانات لتسهيل استخدام PDO في أي صفحة تستدعي الهيدر
require_once __DIR__ . '/db.php';

// جلب إعدادات الموقع تلقائياً لتكون متاحة في كل الصفحات
$settings = [
    'site_name' => 'Velora Beauty',
    'phone' => '',
    'email' => '',
    'whatsapp_number' => '',
    'facebook_url' => '',
    'instagram_url' => '',
    'footer_text' => '© 2026 Velora Beauty. جميع الحقوق محفوظة.'
];

try {
    $stmt = $pdo->query("SELECT site_name, phone, email, whatsapp_number, facebook_url, instagram_url, footer_text FROM site_settings LIMIT 1");
    $db_settings = $stmt->fetch();

    if ($db_settings) {
        $settings = array_merge($settings, array_filter($db_settings, function ($value) {
            return $value !== null;
        }));
    }
} catch (PDOException $e) {
    $settings = array_merge($settings, [
        'site_name' => 'Velora Beauty',
        'footer_text' => '© 2026 Velora Beauty. جميع الحقوق محفوظة.'
    ]);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['site_name']); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header class="main-header">
        <div class="container header-wrapper">
            <div class="logo-area">
                <a href="index.php">
                    <span class="brand-name"><?php echo htmlspecialchars($settings['site_name']); ?></span>
                </a>
            </div>

            <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="فتح القائمة" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="nav-menu" id="main-nav-menu">
                <ul>
                    <li><a href="#hero">الرئيسية</a></li>
                    <li><a href="#tips">نصائح العناية</a></li>
                    <li><a href="#products">منتجاتنا</a></li>
                    <li><a href="#quiz">أنتِ طبيبة نفسك</a></li>
                    <li><a href="#testimonials">آراء عملائنا</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="#favorites" class="action-btn" id="fav-icon-btn">
                    <i class="far fa-heart"></i>
                    <span class="badge" id="fav-count">0</span>
                </a>

                <a href="#cart" class="action-btn" id="cart-icon-btn">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="badge" id="cart-count">0</span>
                </a>

                <a href="admin/index.php" class="action-btn" title="لوحة التحكم">
                    <i class="far fa-user"></i>
                </a>
            </div>
            <!-- نافذة عربة التسوق الجانبية (Cart Drawer) -->
            <div id="cart-drawer-overlay" class="cart-overlay"></div>
            <div id="cart-drawer" class="cart-drawer">
                <div class="cart-drawer-header">
                    <h3>عربة التسوق (<span id="cart-drawer-count">0</span>)</h3>
                    <button id="close-cart-btn" class="close-cart-btn">&times;</button>
                </div>

                <!-- حاوية المنتجات المضافة -->
                <div class="cart-drawer-items" id="cart-drawer-items">
                    <!-- سيتم توليد العناصر هنا ديناميكياً بواسطة JavaScript -->
                </div>

                <!-- ملخص السلة وأزرار الشراء -->
                <div class="cart-drawer-footer">
                    <div class="cart-subtotal">
                        <span>إجمالي المنتجات:</span>
                        <span id="cart-subtotal-val">0.00 ج.م</span>
                    </div>
                    <p class="shipping-notice">تكلفة الشحن تُحسب في الخطوة التالية</p>
                    <div class="cart-drawer-actions">
                        <a href="checkout.php" class="btn btn-primary btn-block">إتمام الطلب الشحن <i class="fas fa-credit-card"></i></a>
                        <button id="continue-shopping" class="btn btn-outline btn-block">متابعة التسوق</button>
                    </div>
                </div>
            </div>
        </div>
    </header>