<?php
require_once 'auth.php';
require_once '../includes/db.php';

$site_name = 'Velora Beauty';
$phone = '';
$email = '';
$whatsapp_number = '';
$facebook_url = '';
$instagram_url = '';
$footer_text = '© 2026 Velora Beauty. جميع الحقوق محفوظة.';
$success_msg = '';
$error_msg = '';

try {
    $settings_stmt = $pdo->query('SELECT * FROM site_settings LIMIT 1');
    $existing_settings = $settings_stmt->fetch();

    if ($existing_settings) {
        $site_name = $existing_settings['site_name'] ?? $site_name;
        $phone = $existing_settings['phone'] ?? $phone;
        $email = $existing_settings['email'] ?? $email;
        $whatsapp_number = $existing_settings['whatsapp_number'] ?? $whatsapp_number;
        $facebook_url = $existing_settings['facebook_url'] ?? $facebook_url;
        $instagram_url = $existing_settings['instagram_url'] ?? $instagram_url;
        $footer_text = $existing_settings['footer_text'] ?? $footer_text;
    }
} catch (PDOException $e) {
    $error_msg = 'تعذر قراءة الإعدادات الحالية.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = trim($_POST['site_name'] ?? 'Velora Beauty');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $whatsapp_number = trim($_POST['whatsapp_number'] ?? '');
    $facebook_url = trim($_POST['facebook_url'] ?? '');
    $instagram_url = trim($_POST['instagram_url'] ?? '');
    $footer_text = trim($_POST['footer_text'] ?? '');

    try {
        $check_stmt = $pdo->query('SELECT COUNT(*) FROM site_settings');
        $count = (int)$check_stmt->fetchColumn();

        if ($count > 0) {
            $update_stmt = $pdo->prepare('UPDATE site_settings SET site_name = ?, phone = ?, email = ?, whatsapp_number = ?, facebook_url = ?, instagram_url = ?, footer_text = ?');
            $update_stmt->execute([$site_name, $phone, $email, $whatsapp_number, $facebook_url, $instagram_url, $footer_text]);
        } else {
            $insert_stmt = $pdo->prepare('INSERT INTO site_settings (site_name, phone, email, whatsapp_number, facebook_url, instagram_url, footer_text) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $insert_stmt->execute([$site_name, $phone, $email, $whatsapp_number, $facebook_url, $instagram_url, $footer_text]);
        }

        $success_msg = 'تم حفظ الإعدادات بنجاح.';
    } catch (PDOException $e) {
        $error_msg = 'تعذر حفظ الإعدادات: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإعدادات | Velora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color:#8C2D38; --bg-color:#FAF6F0; --text-color:#2C2C2C; --border-color:#E6DFD5; --white:#FFFFFF; --danger:#C62828; --success:#2E7D32; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg-color); color: var(--text-color); }
        .admin-header { background: var(--white); border-bottom: 1px solid var(--border-color); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .card { background: var(--white); border: 1px solid var(--border-color); border-radius: 18px; padding: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 8px; font-weight: 700; }
        input, textarea { width: 100%; padding: 12px 14px; border: 1px solid var(--border-color); border-radius: 10px; }
        button { background: var(--primary-color); color: var(--white); border: none; padding: 12px 18px; border-radius: 10px; cursor: pointer; font-weight: 700; }
        .alert-success { background: #E8F5E9; color: var(--success); border: 1px solid #C8E6C9; padding: 12px; border-radius: 10px; margin-bottom: 16px; }
        .alert-error { background: #FFF5F5; color: var(--danger); border: 1px solid #F5C2C2; padding: 12px; border-radius: 10px; margin-bottom: 16px; }
    </style>
</head>
<body>
<header class="admin-header">
    <h1>الإعدادات | Velora</h1>
    <a href="dashboard.php" style="color: var(--primary-color); text-decoration: none; font-weight: 700;"><i class="fas fa-arrow-right"></i> العودة للوحة التحكم</a>
</header>
<div class="container">
    <div class="card">
        <h2>تعديل بيانات الموقع</h2>
        <?php if (!empty($success_msg)): ?><div class="alert-success"><?php echo htmlspecialchars($success_msg); ?></div><?php endif; ?>
        <?php if (!empty($error_msg)): ?><div class="alert-error"><?php echo htmlspecialchars($error_msg); ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="site_name">اسم الموقع</label>
                <input id="site_name" name="site_name" value="<?php echo htmlspecialchars($site_name); ?>">
            </div>
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
            </div>
            <div class="form-group">
                <label for="email">البريد الإلكتروني</label>
                <input id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
            </div>
            <div class="form-group">
                <label for="whatsapp_number">رقم واتساب</label>
                <input id="whatsapp_number" name="whatsapp_number" value="<?php echo htmlspecialchars($whatsapp_number); ?>">
            </div>
            <div class="form-group">
                <label for="facebook_url">رابط فيسبوك</label>
                <input id="facebook_url" name="facebook_url" value="<?php echo htmlspecialchars($facebook_url); ?>">
            </div>
            <div class="form-group">
                <label for="instagram_url">رابط إنستغرام</label>
                <input id="instagram_url" name="instagram_url" value="<?php echo htmlspecialchars($instagram_url); ?>">
            </div>
            <div class="form-group">
                <label for="footer_text">نص الفوتر</label>
                <textarea id="footer_text" name="footer_text" rows="3"><?php echo htmlspecialchars($footer_text); ?></textarea>
            </div>
            <button type="submit"><i class="fas fa-save"></i> حفظ الإعدادات</button>
        </form>
    </div>
</div>
</body>
</html>
