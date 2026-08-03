<?php
// تضمين الهيدر وقاعدة البيانات
require_once 'includes/header.php';

// جلب قائمة المحافظات من قاعدة البيانات لعرضها في نموذج الشحن
try {
    $gov_stmt = $pdo->query("SELECT * FROM shipping_governorates ORDER BY name ASC");
    $governorates = $gov_stmt->fetchAll();
} catch (PDOException $e) {
    $governorates = [];
}

// جلب بيانات المنتجات من قاعدة البيانات لعرض ملخص الطلب بدلاً من القيم الثابتة
$products_info = [];
try {
    $products_stmt = $pdo->query("SELECT id, name, price FROM products ORDER BY id ASC");
    while ($product_row = $products_stmt->fetch()) {
        $products_info[(int)$product_row['id']] = [
            'name' => $product_row['name'],
            'price' => (float)$product_row['price']
        ];
    }
} catch (PDOException $e) {
    $products_info = [];
}

$products_data_json = json_encode($products_info, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

// متغيرات لمعالجة الأخطاء والنجاح
$error_msg = "";
$success_redirect = false;
$new_order_id = 0;

// معالجة إرسال الفورم (عندما يضغط العميل على تأكيد الطلب)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $governorate_id = (int)($_POST['governorate_id'] ?? 0);
    $address_details = trim($_POST['address_details'] ?? '');
    $cart_json = $_POST['cart_data'] ?? ''; // بيانات السلة المرسلة كـ JSON مخفي

    if (empty($customer_name) || empty($phone) || $governorate_id <= 0 || empty($address_details)) {
        $error_msg = "يرجى ملء جميع الحقول المطلوبة بشكل صحيح.";
    } else {
        $cart_items = json_decode($cart_json, true);

        if (!is_array($cart_items) || empty($cart_items)) {
            $error_msg = "عربتك فارغة! لا يمكن إتمام الطلب بدون منتجات.";
        } else {
            try {
                // بدء عملية Transaction لضمان حفظ الطلب وتفاصيله معاً بأمان
                $pdo->beginTransaction();

                // 1. جلب سعر شحن المحافظة المختارة من السيرفر (لحماية السعر من التلاعب)
                $ship_stmt = $pdo->prepare("SELECT shipping_cost FROM shipping_governorates WHERE id = ?");
                $ship_stmt->execute([$governorate_id]);
                $ship_data = $ship_stmt->fetch();
                $shipping_cost = $ship_data ? $ship_data['shipping_cost'] : 0.00;

                // 2. حساب إجمالي أسعار المنتجات الفعلي من قاعدة البيانات مباشرة
                $products_total = 0;
                $validated_items = [];

                foreach ($cart_items as $item) {
                    $p_id = (int)$item['id'];
                    $qty = (int)$item['qty'];
                    if ($qty <= 0) continue;

                    $p_stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
                    $p_stmt->execute([$p_id]);
                    $product_db = $p_stmt->fetch();

                    if ($product_db) {
                        $price = $product_db['price'];
                        $products_total += ($price * $qty);
                        $validated_items[] = [
                            'product_id' => $p_id,
                            'quantity' => $qty,
                            'price' => $price
                        ];
                    }
                }

                $total_amount = $products_total + $shipping_cost;

                if (count($validated_items) > 0) {
                    // 3. إدخال الطلب في جدول orders
                    $order_insert = $pdo->prepare("
                        INSERT INTO `orders` (`customer_name`, `phone`, `governorate_id`, `address_details`, `shipping_cost`, `total_amount`, `status`) 
                        VALUES (?, ?, ?, ?, ?, ?, 'قيد المراجعة')
                    ");
                    $order_insert->execute([$customer_name, $phone, $governorate_id, $address_details, $shipping_cost, $total_amount]);
                    $new_order_id = $pdo->lastInsertId();

                    // 4. إدخال تفاصيل المنتجات في جدول order_items
                    $item_insert = $pdo->prepare("
                        INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) 
                        VALUES (?, ?, ?, ?)
                    ");
                    foreach ($validated_items as $v_item) {
                        $item_insert->execute([$new_order_id, $v_item['product_id'], $v_item['quantity'], $v_item['price']]);
                    }

                    // إنهاء الـ Transaction بنجاح
                    $pdo->commit();
                    $success_redirect = true;
                } else {
                    $pdo->rollBack();
                    $error_msg = "حدث خطأ في قراءة بيانات المنتجات.";
                }

            } catch (PDOException $e) {
                $pdo->rollBack();
                $error_msg = "فشل في تسجيل الطلب: " . $e->getMessage();
            }
        }
    }
}
?>

<!-- ==========================================
     صفحة إتمام الشحن والطلب (Checkout Page)
     ========================================== -->
<section class="checkout-section">
    <div class="container">
        
        <?php if (!empty($error_msg)): ?>
            <div class="checkout-error-banner">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>

        <div class="checkout-grid">
            
            <!-- العمود الأول: نموذج تفاصيل الشحن -->
            <div class="checkout-form-container">
                <h2 class="checkout-title"><i class="fas fa-truck-moving"></i> تفاصيل شحن الطلب</h2>
                <div class="title-divider" style="margin: 10px 0 30px;"></div>

                <form id="checkout-form" method="POST" action="checkout.php">
                    <!-- حقل مخفي سيتم تعبئته بمصفوفة السلة عبر الـ JS قبل الإرسال -->
                    <input type="hidden" name="cart_data" id="hidden-cart-data">

                    <div class="form-group">
                        <label for="customer_name">الاسم بالكامل *</label>
                        <input type="text" id="customer_name" name="customer_name" placeholder="اكتب اسمك الثلاثي" required value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">رقم الهاتف النشط (للتواصل عند التوصيل) *</label>
                        <input type="tel" id="phone" name="phone" placeholder="مثال: 01xxxxxxxxx" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="governorate_id">المحافظة *</label>
                        <select id="governorate_id" name="governorate_id" required onchange="updateShippingCost()">
                            <option value="" data-cost="0" selected disabled>اختر محافظتك</option>
                            <?php foreach ($governorates as $gov): ?>
                                <option value="<?php echo $gov['id']; ?>" data-cost="<?php echo $gov['shipping_cost']; ?>" <?php echo (isset($_POST['governorate_id']) && $_POST['governorate_id'] == $gov['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($gov['name']); ?> (شحن: <?php echo number_format($gov['shipping_cost'], 0); ?> ج.م)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="address_details">العنوان بالتفصيل (المنطقة / اسم الشارع / رقم العقار والدور) *</label>
                        <textarea id="address_details" name="address_details" rows="4" placeholder="يرجى كتابة العنوان بدقة لتسريع عملية التوصيل" required><?php echo isset($_POST['address_details']) ? htmlspecialchars($_POST['address_details']) : ''; ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-confirm-order">تأكيد وشحن الطلب الآن <i class="fas fa-check-circle"></i></button>
                </form>
            </div>

            <!-- العمود الثاني: ملخص الطلب والمنتجات -->
            <div class="checkout-summary-container">
                <h2 class="checkout-title"><i class="fas fa-shopping-bag"></i> ملخص طلبكِ</h2>
                <div class="title-divider" style="margin: 10px 0 30px;"></div>

                <div class="checkout-summary-items" id="checkout-summary-items">
                    <!-- سيتم بناؤه بالـ JS بناء على السلة -->
                </div>

                <div class="checkout-totals">
                    <div class="total-row">
                        <span>إجمالي المنتجات:</span>
                        <span id="summary-subtotal">0.00 ج.م</span>
                    </div>
                    <div class="total-row">
                        <span>تكلفة الشحن:</span>
                        <span id="summary-shipping">0.00 ج.م</span>
                    </div>
                    <hr class="summary-hr">
                    <div class="total-row grand-total-row">
                        <span>الإجمالي الكلي:</span>
                        <span id="summary-grand-total">0.00 ج.م</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- كود الـ JavaScript الخاص بالـ Checkout والربط بـ LocalStorage -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    const cart = JSON.parse(localStorage.getItem("velora_cart")) || [];
    
    // إذا كانت السلة فارغة تماماً، أرجع العميل للرئيسية
    if (cart.length === 0 && !<?php echo $success_redirect ? 'true' : 'false'; ?>) {
        alert("سلتك فارغة، يرجى إضافة منتجات أولاً!");
        window.location.href = "index.php";
        return;
    }

    const summaryContainer = document.getElementById("checkout-summary-items");
    if (!summaryContainer) {
        return;
    }

    // المنتجات المتاحة في قاعدة البيانات
    const productsInfo = <?php echo $products_data_json ?: '{}'; ?>;

    // وضع بيانات السلة الحالية داخل الحقل المخفي ليرسلها الـ Form إلى السيرفر
    document.getElementById("hidden-cart-data").value = JSON.stringify(cart);

    // بناء واجهة ملخص الطلب
    let subtotal = 0;

    cart.forEach(item => {
        const prod = productsInfo[item.id];
        if (prod) {
            subtotal += (prod.price * item.qty);
            summaryContainer.innerHTML += `
                <div class="summary-item">
                    <div class="item-name-qty">
                        <span class="summary-item-name">${prod.name}</span>
                        <span class="summary-item-qty">x ${item.qty}</span>
                    </div>
                    <span class="summary-item-total">${(prod.price * item.qty).toFixed(2)} ج.م</span>
                </div>
            `;
        }
    });

    document.getElementById("summary-subtotal").textContent = subtotal.toFixed(2) + " ج.م";
    
    // استدعاء دالة التحديث لتحديد الإجماليات الأولية
    window.updateShippingCost = function() {
        const selectElement = document.getElementById("governorate_id");
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const shippingCost = parseFloat(selectedOption.getAttribute("data-cost")) || 0;

        const grandTotal = subtotal + shippingCost;

        document.getElementById("summary-shipping").textContent = shippingCost.toFixed(2) + " ج.م";
        document.getElementById("summary-grand-total").textContent = grandTotal.toFixed(2) + " ج.م";
    };

    // تشغيل التحديث الأولي في حال كانت هناك محافظة محددة مسبقاً
    updateShippingCost();

    // في حال نجاح تسجيل الطلب بالسيرفر، نقوم بتفريغ السلة ونقل العميل لصفحة النجاح
    <?php if ($success_redirect): ?>
        localStorage.removeItem("velora_cart");
        window.location.href = "success.php?order_id=<?php echo $new_order_id; ?>";
    <?php endif; ?>
});
</script>

<?php
// تضمين الفوتر
require_once 'includes/footer.php';
?>