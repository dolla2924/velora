<?php
// تضمين الهيدر وقاعدة البيانات
require_once 'includes/header.php';

// التحقق من إرسال معرف المنتج وصحته
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    echo '<div class="container" style="padding:100px 0; text-align:center;"><h2>عذراً، المنتج غير موجود.</h2><a href="index.php" class="btn btn-primary" style="margin-top:20px;">العودة للرئيسية</a></div>';
    require_once 'includes/footer.php';
    exit;
}

try {
    // 1. جلب تفاصيل المنتج الأساسية
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if (!$product) {
        echo '<div class="container" style="padding:100px 0; text-align:center;"><h2>عذراً، المنتج غير موجود.</h2><a href="index.php" class="btn btn-primary" style="margin-top:20px;">العودة للرئيسية</a></div>';
        require_once 'includes/footer.php';
        exit;
    }

    // 2. جلب كافة الصور المرتبطة بالمنتج
    $img_stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC");
    $img_stmt->execute([$product_id]);
    $images = $img_stmt->fetchAll();

} catch (PDOException $e) {
    die("حدث خطأ أثناء جلب تفاصيل المنتج: " . $e->getMessage());
}
?>

<section class="product-details-section">
    <div class="container">
        <div class="details-grid">
            
            <div class="product-gallery">
                <div class="main-image-box">
                    <?php 
                    // الصورة الرئيسية هي الأولى في المصفوفة (بسبب الترتيب بترتيب الرئيسي أولاً)
                    $main_img = isset($images[0]) ? $images[0]['image_path'] : 'assets/images/default-product.svg';
                    ?>
                    <img src="<?php echo htmlspecialchars($main_img); ?>" id="current-main-img" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.onerror=null; this.src='assets/images/default-product.svg';">
                </div>
                
                <?php if (count($images) > 1): ?>
                    <div class="thumbnails-grid">
                        <?php foreach ($images as $index => $img): ?>
                            <div class="thumb-box <?php echo $index === 0 ? 'active-thumb' : ''; ?>" onclick="changeMainImage('<?php echo htmlspecialchars($img['image_path']); ?>', this)">
                                <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="صورة فرعية للمنتج">
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="product-details-info">
                <nav class="breadcrumb-nav">
                    <a href="index.php">الرئيسية</a> / <a href="index.php#products">منتجاتنا</a> / <span><?php echo htmlspecialchars($product['name']); ?></span>
                </nav>

                <h1 class="details-product-name"><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="details-product-price"><?php echo number_format($product['price'], 2); ?> ج.م</div>
                
                <p class="details-product-desc"><?php echo nl2br(htmlspecialchars(trim((string)($product['description'] ?? '')))); ?></p>
                
                <hr class="divider">

                <div class="purchase-actions-box">
                    <div class="quantity-selector">
                        <button type="button" onclick="adjustQty(-1)"><i class="fas fa-minus"></i></button>
                        <input type="number" id="purchase-qty" value="1" min="1" max="10" readonly>
                        <button type="button" onclick="adjustQty(1)"><i class="fas fa-plus"></i></button>
                    </div>
                    
                    <button class="btn btn-primary btn-large-add" onclick="addProductToCart(<?php echo $product['id']; ?>)">
                        إضافة إلى عربة التسوق <i class="fas fa-shopping-bag"></i>
                    </button>
                </div>
            </div>

        </div>

        <div class="product-info-tabs">
            <div class="tabs-header">
                <button class="tab-btn active" onclick="switchTab(event, 'tab-features')">المميزات</button>
                <button class="tab-btn" onclick="switchTab(event, 'tab-usage')">طريقة الاستخدام</button>
                <button class="tab-btn" onclick="switchTab(event, 'tab-ingredients')">المكونات</button>
                <button class="tab-btn" onclick="switchTab(event, 'tab-warnings')">تحذيرات هامّة</button>
            </div>

            <div class="tabs-content-container">
                <div id="tab-features" class="tab-content active-content">
                    <p><?php echo !empty(trim((string)($product['features'] ?? ''))) ? nl2br(htmlspecialchars(trim((string)$product['features']))) : 'لا توجد تفاصيل حالياً.'; ?></p>
                </div>
                <div id="tab-usage" class="tab-content">
                    <p><?php echo !empty(trim((string)($product['usage_instruction'] ?? ''))) ? nl2br(htmlspecialchars(trim((string)$product['usage_instruction']))) : 'لا توجد تفاصيل حالياً.'; ?></p>
                </div>
                <div id="tab-ingredients" class="tab-content">
                    <p class="ingredients-list"><?php echo !empty(trim((string)($product['ingredients'] ?? ''))) ? nl2br(htmlspecialchars(trim((string)$product['ingredients']))) : 'لا توجد تفاصيل حالياً.'; ?></p>
                </div>
                <div id="tab-warnings" class="tab-content">
                    <p class="warning-text"><i class="fas fa-exclamation-triangle"></i> <?php echo !empty(trim((string)($product['warnings'] ?? ''))) ? nl2br(htmlspecialchars(trim((string)$product['warnings']))) : 'لا توجد تفاصيل حالياً.'; ?></p>
                </div>
            </div>
        </div>

    </div>
</section>

<script>
// تغيير الصورة الرئيسية عند الضغط على المصغرات
function changeMainImage(imgSrc, thumbElement) {
    document.getElementById('current-main-img').src = imgSrc;
    
    // تحديث كلاس النشاط للمصغرات
    document.querySelectorAll('.thumb-box').forEach(box => {
        box.classList.remove('active-thumb');
    });
    thumbElement.classList.add('active-thumb');
}

// التحكم في كمية المنتج المراد شراؤها
function adjustQty(amount) {
    const qtyInput = document.getElementById('purchase-qty');
    let currentVal = parseInt(qtyInput.value);
    currentVal += amount;
    if (currentVal >= 1 && currentVal <= 10) {
        qtyInput.value = currentVal;
    }
}

// التبديل بين التبويبات (Tabs)
function switchTab(event, tabId) {
    // إخفاء كافة المحتويات وإزالة النشاط من الأزرار
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active-content');
    });
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });

    // إظهار التبويب الحالي وتنشيط الزر الخاص به
    document.getElementById(tabId).classList.add('active-content');
    event.currentTarget.classList.add('active');
}

// وظيفة مؤقتة للإضافة للسلة سيتم ربطها بنظام عربة التسوق بالجافا سكريبت لاحقاً
function addProductToCart(productId) {
    const qty = parseInt(document.getElementById('purchase-qty').value);
    // استدعاء الدالة العالمية المعرفة بملف الـ main.js المربوط بالـ LocalStorage
    window.addToCart(productId, qty);
}
</script>

<?php
// تضمين الفوتر
require_once 'includes/footer.php';
?>