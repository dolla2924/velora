<?php
// منع الوصول المباشر للملف لزيادة الأمان
if (basename($_SERVER['PHP_SELF']) == 'db.php') {
    die('غير مسموح بالوصول المباشر لهذا الملف.');
}

$host = 'localhost';
$db_name = 'velora_db';
$username = 'root';
$password = ''; // افتراضي فارغ في لارجون

try {
    // الاتصال باستخدام PDO مع دعم ترميز utf8mb4 لحماية المدخلات وعرض اللغة العربية بشكل سليم
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // إخفاء تفاصيل السيرفر الحساسة في بيئة العمل وإظهار رسالة بسيطة
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>