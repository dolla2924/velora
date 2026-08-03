<?php
// admin/login.php
session_start();

// إذا كان مسجل دخوله بالفعل، يذهب للوحة التحكم مباشرة
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // يمكنك تغيير اسم المستخدم وكلمة المرور من هنا
    if ($username === "admin" && $password === "velora2026") {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة!";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الإدارة | Velora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #8C2D38;
            --bg-color: #FAF6F0;
            --text-color: #2C2C2C;
            --border-color: #E6DFD5;
            --white: #FFFFFF;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Cairo', sans-serif; }
        body { background-color: var(--bg-color); display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .login-card { background: var(--white); border: 1px solid var(--border-color); padding: 40px 30px; border-radius: 24px; width: 100%; max-width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; }
        .logo { color: var(--primary-color); font-size: 2rem; font-weight: 800; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; text-align: right; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; color: var(--text-color); }
        .form-group input { width: 100%; padding: 12px 15px; border: 1.5px solid var(--border-color); border-radius: 10px; font-size: 0.95rem; outline: none; }
        .form-group input:focus { border-color: var(--primary-color); }
        .btn-login { width: 100%; background: var(--primary-color); color: var(--white); border: none; padding: 12px; border-radius: 10px; font-size: 1rem; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-login:hover { background: #72242D; }
        .error-msg { background: #FFF5F5; border: 1px solid #F5C2C2; color: #9C2A2A; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; font-weight: 600; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo">Velora Admin</div>
    
    <?php if(!empty($error)): ?>
        <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" required placeholder="admin">
        </div>
        <div class="form-group">
            <label>كلمة المرور</label>
            <input type="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn-login">دخول <i class="fas fa-sign-in-alt"></i></button>
    </form>
</div>

</body>
</html>