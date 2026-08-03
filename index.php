<?php
// تضمين الهيدر وقاعدة البيانات تلقائياً
require_once 'includes/header.php';

$quiz_products = [];
try {
    $products_query = "
        SELECT p.id, p.name, p.price,
               (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) AS image_path
        FROM products p
        ORDER BY p.id ASC
    ";
    $products_stmt = $pdo->query($products_query);
    $products_rows = $products_stmt->fetchAll();

    foreach ($products_rows as $row) {
        $quiz_products[(int)$row['id']] = [
            'name' => $row['name'],
            'price' => (float)$row['price'],
            'image' => !empty($row['image_path']) ? $row['image_path'] : 'assets/images/default-product.svg'
        ];
    }
} catch (PDOException $e) {
    $quiz_products = [];
}
?>

<section id="hero" class="hero-section">
    <div class="container hero-wrapper">
        <div class="hero-content">
            <span class="hero-subtitle">جمالكِ الطبيعي يبدأ من هنا</span>
            <h1 class="hero-title">عناية فائقة تليق بنضارة بشرتكِ</h1>
            <p class="hero-desc">اكتشفي تشكيلتنا الحصرية المبتكرة من سيرومات ومستحضرات العناية بالبشرة، المصممة خصيصاً لتمنحكِ إشراقة طبيعية وبشرة صحية خالية من العيوب.</p>
            <div class="hero-buttons">
                <a href="#products" class="btn btn-primary">تسوقي الآن <i class="fas fa-shopping-bag"></i></a>
                <a href="#quiz" class="btn btn-outline">اعرفي المزيد <i class="fas fa-magic"></i></a>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-img-backdrop"></div>
            <img src="assets/images/logo.jpeg" alt="Velora Banner" class="hero-img-element" onerror="this.onerror=null; this.src='assets/images/default-product.svg';">
        </div>
    </div>
</section>

<section id="tips" class="tips-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">روتينك اليومي</span>
            <h2 class="section-title">نصائح ذهبية لبشرة نضرة صحية</h2>
            <div class="title-divider"></div>
        </div>

        <div class="tips-grid">
            <div class="tip-card">
                <div class="tip-icon"><i class="fas fa-tint"></i></div>
                <h3>شرب كميات وفيرة من المياه</h3>
                <p>الترطيب الداخلي هو أساس نضارة البشرة، احرصي على شرب 8 أكواب ماء يومياً على الأقل.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="fas fa-sun"></i></div>
                <h3>استخدام واقي الشمس يومياً</h3>
                <p>احمي بشرتكِ من الأشعة فوق البنفسجية الضارة لتجنب التصبغات والشيخوخة المبكرة.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="fas fa-sparkles"></i></div>
                <h3>تنظيف البشرة بلطف</h3>
                <p>استخدمي غسولاً خفيفاً مرتين يومياً لإزالة الأوساخ والدهون الزائدة دون تجفيفها.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="fas fa-cloud-moon"></i></div>
                <h3>النوم الكافي ليلاً</h3>
                <p>النوم لمدة 7-8 ساعات يساعد الخلايا على تجديد نفسها وإصلاح تضرر البشرة طبيعياً.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="fas fa-leaf"></i></div>
                <h3>ترطيب البشرة المستمر</h3>
                <p>احرصي على استخدام مرطب متوافق مع نوع بشرتكِ لحبس الرطوبة وحماية حاجز البشرة.</p>
            </div>
            <div class="tip-card">
                <div class="tip-icon"><i class="fas fa-ban"></i></div>
                <h3>تجنب المنتجات الضارة</h3>
                <p>ابتعدي عن المنتجات التي تحتوي على الكحول القاسي أو المواد الكيميائية المهيجة.</p>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     3. قسم المنتجات الديناميكي (Products Section)
     ========================================== -->
<section id="products" class="products-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">تشكيلتنا المختارة</span>
            <h2 class="section-title">منتجاتنا العلاجية الأكثر مبيعاً</h2>
            <div class="title-divider"></div>
        </div>

        <div class="products-grid">
            <?php
            try {
                // جلب الـ 3 منتجات مع الصورة الرئيسية الخاصة بكل منتج
                $query = "
                    SELECT p.*, pi.image_path 
                    FROM products p
                    LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1
                    LIMIT 3
                ";
                $stmt = $pdo->query($query);
                $products = $stmt->fetchAll();

                if (count($products) > 0) {
                    foreach ($products as $product) {
                        // تعيين صورة افتراضية في حال لم تتوفر صورة للمنتج
                        $main_image = !empty($product['image_path']) ? $product['image_path'] : 'assets/images/default-product.svg';
                        ?>
                        <!-- كارت المنتج الاحترافي -->
                        <div class="product-card">
                            <!-- الأزرار السريعة أعلى الكارت -->
                            <div class="product-badge-actions">
                                <button class="fav-action-btn" data-id="<?php echo $product['id']; ?>" title="أضف للمفضلة">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>

                            <!-- صورة المنتج مع تأثير الزووم -->
                            <div class="product-img-wrapper">
                                <img src="<?php echo htmlspecialchars($main_image); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image-el">
                            </div>

                            <!-- تفاصيل المنتج -->
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price"><?php echo number_format($product['price'], 2); ?> ج.م</div>
                                <p class="product-short-desc">
                                    <?php 
                                    $short_desc = trim((string)($product['description'] ?? ''));
                                    echo htmlspecialchars(mb_strimwidth($short_desc, 0, 110, "..."));
                                    ?>
                                </p>

                                <!-- أزرار التحكم بالمنتج -->
                                <div class="product-actions-footer">
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn-view-details" title="عرض التفاصيل">
                                        عرض التفاصيل <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="btn-add-to-cart" data-id="<?php echo $product['id']; ?>">
                                        سلة الشراء <i class="fas fa-shopping-basket"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p class="no-products">لم يتم العثور على منتجات حالياً.</p>';
                }
            } catch (PDOException $e) {
                echo '<p class="error-msg">حدث خطأ أثناء تحميل المنتجات.</p>';
            }
            ?>
        </div>
    </div>
</section>

<!-- ==========================================
     4. قسم أنتِ طبيبة نفسك (Skin Quiz Section)
     ========================================== -->
<section id="quiz" class="quiz-section">
    <div class="container">
        <div class="quiz-wrapper">
            <div class="quiz-content">
                <span class="section-subtitle">اكتشفي روتينك المثالي</span>
                <h2 class="section-title">أنتِ طبيبة نفسكِ</h2>
                <p class="quiz-desc">أجيبي عن هذا السؤال السريع لنقوم بترشيح المنتج الأنسب لاحتياجات بشرتكِ الحالية.</p>
                
                <div class="quiz-box">
                    <?php
                    try {
                        // جلب السؤال الأول من قاعدة البيانات
                        $q_stmt = $pdo->query("SELECT * FROM skin_questions LIMIT 1");
                        $question = $q_stmt->fetch();

                        if ($question) {
                            echo '<h3 class="quiz-question">' . htmlspecialchars($question['question_text']) . '</h3>';
                            
                            // جلب الإجابات المرتبطة بهذا السؤال
                            $a_stmt = $pdo->prepare("SELECT * FROM skin_answers WHERE question_id = ?");
                            $a_stmt->execute([$question['id']]);
                            $answers = $a_stmt->fetchAll();

                            echo '<div class="quiz-options">';
                            foreach ($answers as $answer) {
                                // دمج ID المنتج المرشح داخل الزر لاستخدامه لاحقاً في الجافا سكريبت
                                echo '<button class="quiz-option-btn" data-recommended-id="' . $answer['recommended_product_id'] . '">';
                                echo htmlspecialchars($answer['answer_text']);
                                echo '</button>';
                            }
                            echo '</div>';
                        } else {
                            echo '<p class="text-muted">جاري إضافة أسئلة الاختبار...</p>';
                        }
                    } catch (PDOException $e) {
                        echo '<p class="error-msg">حدث خطأ في تحميل الاختبار.</p>';
                    }
                    ?>
                </div>
                
                <!-- حاوية النتيجة (ستكون مخفية وسنظهرها باستخدام جافا سكريبت لاحقاً) -->
                <div id="quiz-result-container" class="quiz-result hidden">
                    <!-- سيتم عرض المنتج المرشح هنا -->
                </div>

            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     5. قسم آراء وتقييمات العملاء (Testimonials Section)
     ========================================== -->
<section id="testimonials" class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle">قصص نجاح عملائنا</span>
            <h2 class="section-title">ماذا يقولون عن Velora؟</h2>
            <div class="title-divider"></div>
        </div>

        <div class="testimonials-grid">
            <?php
            try {
                // جلب التقييمات من قاعدة البيانات
                $rev_stmt = $pdo->query("SELECT * FROM reviews ORDER BY id DESC LIMIT 3");
                $reviews = $rev_stmt->fetchAll();

                if (count($reviews) > 0) {
                    foreach ($reviews as $review) {
                        ?>
                        <div class="testimonial-card">
                            <div class="stars-rating">
                                <?php
                                // رسم النجوم بناءً على التقييم المخزن
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $review['rating']) {
                                        echo '<i class="fas fa-star"></i>';
                                    } else {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <p class="testimonial-comment">"<?php echo htmlspecialchars($review['comment']); ?>"</p>
                            <div class="testimonial-user">
                                <div class="user-avatar">
                                    <!-- صورة رمزية افتراضية أنيقة باللون المارون -->
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="user-details">
                                    <h4 class="user-name"><?php echo htmlspecialchars($review['client_name']); ?></h4>
                                    <span class="user-status">عميل ممتن</span>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p class="text-muted">لا توجد تقييمات حالياً.</p>';
                }
            } catch (PDOException $e) {
                echo '<p class="error-msg">حدث خطأ أثناء تحميل التقييمات.</p>';
            }
            ?>
        </div>
    </div>
</section>
<?php
// تضمين الفوتر في نهاية الصفحة
require_once 'includes/footer.php';
?>