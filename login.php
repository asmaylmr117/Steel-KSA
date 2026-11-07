<?php
session_start();
require_once 'db.php';

if (isset($_SESSION['admin_logged'])) {
    header("Location: admin.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $userData = $stmt->fetch();

    if ($userData && ($pass === $userData['password'] || password_verify($pass, $userData['password']))) {
        $_SESSION['admin_logged'] = true;
        $_SESSION['username'] = $userData['username'];
        header("Location: admin.php");
        exit();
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
    <title>تسجيل دخول الأدمن | ستيل للمعدات</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { background: var(--dark-bg); color: #fff; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .login-box { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.1); padding: 40px; border-radius: 20px; width: 90%; max-width: 400px; text-align: center; box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        .login-box h2 { margin-bottom: 25px; font-weight: 900; }
        .login-box h2 span { color: var(--brand-orange); }
        .input-group { margin-bottom: 20px; text-align: right; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 700; font-size: 14px; color: #ccc; }
        .input-group input { width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.2); background: rgba(1, 25, 59, 0.8); color: #fff; outline: none; box-sizing: border-box; font-family: 'Cairo', sans-serif; }
        .input-group input:focus { border-color: var(--brand-orange); }
        .btn-login { width: 100%; padding: 12px; background: var(--brand-orange); border: none; color: #fff; font-weight: 900; border-radius: 10px; cursor: pointer; font-size: 16px; font-family: 'Cairo', sans-serif; transition: 0.3s; }
        .btn-login:hover { opacity: 0.9; }
        .error-msg { color: #ff4757; font-size: 14px; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>تسجيل دخول <span>الأدمن</span></h2>
        <?php if($error): ?><div class="error-msg"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <div class="input-group">
                <label>اسم المستخدم</label>
                <input type="text" name="username" required placeholder="أدخل اسم المستخدم">
            </div>
            <div class="input-group">
                <label>كلمة المرور</label>
                <input type="password" name="password" required placeholder="أدخل كلمة المرور">
            </div>
            <button type="submit" class="btn-login">دخول اللوحة</button>
        </form>
    </div>
</body>
</html>