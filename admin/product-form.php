<?php
// admin/product-form.php
require_once 'auth.php';
require_once '../includes/db.php';

$p_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = ($p_id > 0);

$name = ""; $price = ""; $desc = ""; $features = ""; $usage = ""; $ingredients = ""; $warnings = "";
$main_image_path = "";

// إذا كان تعديل، نجلب البيانات الحالية للمنتج لملء الحقول
if ($is_edit) {
    try {
        $stmt = $pdo->prepare("SELECT p.*, (SELECT image_path FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as main_image FROM products p WHERE p.id = ?");
        $stmt->execute([$p_id]);
        $product = $stmt->fetch();

        if ($product) {
            $name = $product['name'];
            $price = $product['price'];
            $desc = $product['description'];
            $features = $product['features'];
            $usage = $product['usage_instruction'];
            $ingredients = $product['ingredients'];
            $warnings = $product['warnings'];
            $main_image_path = $product['main_image'];
        } else {
            die("المنتج غير موجود.");
        }
    } catch (PDOException $e) {
        die("خطأ: " . $e->getMessage());
    }
}

// معالجة إرسال النموذج (حفظ البيانات)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $desc = trim($_POST['description']);
    $features = trim($_POST['features']);
    $usage = trim($_POST['usage_instruction']);
    $ingredients = trim($_POST['ingredients']);
    $warnings = trim($_POST['warnings']);

    try {
        if ($is_edit) {
            // تحديث المنتج الحالي
            $up_stmt = $pdo->prepare("UPDATE `products` SET `name` = ?, `price` = ?, `description` = ?, `features` = ?, `usage_instruction` = ?, `ingredients` = ?, `warnings` = ? WHERE `id` = ?");
            $up_stmt->execute([$name, $price, $desc, $features, $usage, $ingredients, $warnings, $p_id]);
            $product_id = $p_id;
        } else {
            // إضافة منتج جديد
            $ins_stmt = $pdo->prepare("INSERT INTO `products` (`name`, `price`, `description`, `features`, `usage_instruction`, `ingredients`, `warnings`) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins_stmt->execute([$name, $price, $desc, $features, $usage, $ingredients, $warnings]);
            $product_id = $pdo->lastInsertId();
        }

        // معالجة رفع الصورة إذا تم اختيار ملف
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['main_image']['tmp_name'];
            $file_name = $_FILES['main_image']['name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            // تحديد الامتدادات المسموح بها لتأمين السيرفر
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($file_ext, $allowed_exts)) {
                
                // التأكد من وجود مجلد الصور وحفظ الصورة فيه
                $upload_dir = '../assets/images/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $new_file_name = "product_" . $product_id . "_" . time() . "." . $file_ext;
                $dest_path = $upload_dir . $new_file_name;
                
                if (move_uploaded_file($file_tmp, $dest_path)) {
                    $db_path = "assets/images/" . $new_file_name;
                    
                    if ($is_edit) {
                        // حذف الصورة الرئيسية القديمة من جدول الصور إن وجدت
                        $del_img_stmt = $pdo->prepare("DELETE FROM `product_images` WHERE `product_id` = ? AND `is_main` = 1");
                        $del_img_stmt->execute([$product_id]);
                    }

                    // إدخال مسار الصورة الجديدة في جدول الصور وجعلها رئيسية
                    $img_stmt = $pdo->prepare("INSERT INTO `product_images` (`product_id`, `image_path`, `is_main`) VALUES (?, ?, 1)");
                    $img_stmt->execute([$product_id, $db_path]);
                }
            }
        }

        header("Location: products.php");
        exit;

    } catch (PDOException $e) {
        $error_alert = "حدث خطأ أثناء حفظ البيانات: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_edit ? "تعديل المنتج" : "إضافة منتج جديد"; ?> | Velora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8C2D38;
            --bg-color: #FAF6F0;
            --text-color: #2C2C2C;
            --border-color: #E6DFD5;
            --white: #FFFFFF;
            --danger: #C62828;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); }
        .admin-header { background: var(--white); border-bottom: 1px solid var(--border-color); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .admin-header h1 { font-size: 1.5rem; color: var(--primary-color); font-weight: 800; }
        .container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        
        .form-card { background: var(--white); border: 1px solid var(--border-color); border-radius: 20px; padding: 40px; }
        .form-card h2 { font-size: 1.3rem; margin-bottom: 25px; color: var(--primary-color); font-weight: 700; }
        
        .form-group { margin-bottom: 22px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 1.5px solid var(--border-color); border-radius: 10px; font-size: 0.95rem; outline: none; background-color: var(--bg-color); }
        .form-group input:focus, .form-group textarea:focus { border-color: var(--primary-color); background-color: var(--white); }
        
        .btn-submit { background: var(--primary-color); color: var(--white); border: none; padding: 12px 25px; border-radius: 10px; font-size: 1rem; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #72242D; }
        .btn-cancel { text-decoration: none; background: #ECEFF1; color: #455A64; padding: 12px 25px; border-radius: 10px; font-weight: bold; font-size: 1rem; margin-right: 10px; display: inline-block; }
    </style>
</head>
<body>

<header class="admin-header">
    <h1>لوحة التحكم <i class="fas fa-magic"></i></h1>
    <div>
        <a href="products.php" style="color: var(--primary-color); text-decoration: none; font-weight: bold;"><i class="fas fa-arrow-right"></i> رجوع للمنتجات</a>
    </div>
</header>

<div class="container">
    
    <?php if(isset($error_alert)): ?>
        <div style="background: #FFF5F5; color: var(--danger); padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;"><?php echo $error_alert; ?></div>
    <?php endif; ?>

    <div class="form-card">
        <h2><?php echo $is_edit ? "تعديل تفاصيل المنتج: " . htmlspecialchars($name) : "إضافة منتج جديد للمتجر"; ?></h2>
        
        <!-- التوجيه لنفس الصفحة مع تفعيل ميزة رفع الملفات enctype -->
        <form method="POST" action="product-form.php<?php echo $is_edit ? '?id='.$p_id : ''; ?>" enctype="multipart/form-data">
            
            <div class="form-group">
                <label>اسم المنتج (بالإنجليزية ليتوافق مع التصميم)</label>
                <input type="text" name="name" required placeholder="مثال: Velora Hyaluronic Serum" value="<?php echo htmlspecialchars($name); ?>">
            </div>

            <div class="form-group">
                <label>سعر المنتج (بالجنيه المصري)</label>
                <input type="number" step="0.01" name="price" required placeholder="مثال: 350" value="<?php echo htmlspecialchars($price); ?>">
            </div>

            <div class="form-group">
                <label>صورة المنتج الرئيسية</label>
                <?php if ($is_edit && !empty($main_image_path)): ?>
                    <div style="margin-bottom: 15px;">
                        <span style="display:block; font-size: 0.8rem; color:var(--text-muted); margin-bottom:5px;">الصورة الحالية:</span>
                        <img src="../<?php echo htmlspecialchars($main_image_path); ?>" style="width: 100px; height: 100px; object-fit: contain; border: 1px solid var(--border-color); border-radius: 10px; background: #fff; padding: 5px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="main_image" accept="image/*" <?php echo !$is_edit ? 'required' : ''; ?>>
            </div>

            <div class="form-group">
                <label>الوصف المختصر للمنتج</label>
                <textarea name="description" rows="3" required placeholder="اكتب وصفاً جذاباً ومختصراً يظهر في كارت المنتج وفي الصفحة الفردية"><?php echo htmlspecialchars($desc); ?></textarea>
            </div>

            <div class="form-group">
                <label>مميزات المنتج (يظهر في تبويب المميزات)</label>
                <textarea name="features" rows="4" placeholder="مثال:&#10;- ينعم البشرة بعمق&#10;- يحفز إنتاج الكولاجين الطبيعي"><?php echo htmlspecialchars($features); ?></textarea>
            </div>

            <div class="form-group">
                <label>طريقة الاستخدام (يظهر في تبويب طريقة الاستخدام)</label>
                <textarea name="usage_instruction" rows="3" placeholder="مثال: توضع 3-4 قطرات على بشرة نظيفة وجافة مساءً ويوزع بلطف..."><?php echo htmlspecialchars($usage); ?></textarea>
            </div>

            <div class="form-group">
                <label>المكونات (Ingredients - يظهر في تبويب المكونات)</label>
                <textarea name="ingredients" rows="3" placeholder="مثال: Aqua, Retinol, Glycerin, Hyaluronic Acid..."><?php echo htmlspecialchars($ingredients); ?></textarea>
            </div>

            <div class="form-group">
                <label>تحذيرات هامّة (يظهر في تبويب التحذيرات)</label>
                <textarea name="warnings" rows="2" placeholder="مثال: تجنب ملامسة العينين. للاستخدام الخارجي فقط. يحفظ بعيداً عن متناول الأطفال..."><?php echo htmlspecialchars($warnings); ?></textarea>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn-submit">حفظ البيانات والتعديلات <i class="fas fa-save"></i></button>
                <a href="products.php" class="btn-cancel">إلغاء الرجوع</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>