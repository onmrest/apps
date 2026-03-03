<?php
session_start();
require_once dirname(__DIR__) . '/includes/functions.php';

// Redirect if already logged in
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = getDB()->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            session_regenerate_id(true);
            header('Location: index.php');
            exit;
        }
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
}

$siteName = getSetting('site_name', 'كارز اوكشن');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | <?= h($siteName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        body { display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .login-card { width:100%; max-width:420px; padding:48px 40px; background:var(--dark-card); border:1px solid var(--border); border-radius:var(--radius-lg); }
    </style>
</head>
<body>
<div class="login-card">
    <div style="text-align:center;margin-bottom:36px;">
        <div style="font-size:2.5rem;margin-bottom:12px;">🚗</div>
        <h1 style="font-size:1.5rem;font-weight:800;color:var(--white);"><?= h($siteName) ?></h1>
        <p style="color:var(--text-muted);font-size:.9rem;margin-top:4px;">لوحة التحكم</p>
    </div>

    <?php if ($error): ?>
    <div style="background:rgba(231,76,60,.1);border:1px solid rgba(231,76,60,.25);color:#e74c3c;padding:12px 16px;border-radius:var(--radius);margin-bottom:24px;font-size:.9rem;text-align:center;">
        ❌ <?= h($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form__group">
            <label>اسم المستخدم</label>
            <input type="text" name="username" placeholder="admin" required autocomplete="username" value="<?= h($_POST['username'] ?? '') ?>">
        </div>
        <div class="form__group">
            <label>كلمة المرور</label>
            <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn--primary btn--full" style="margin-top:8px;font-size:1rem;">
            تسجيل الدخول
        </button>
    </form>

    <div style="text-align:center;margin-top:24px;">
        <a href="../index.php" style="color:var(--text-muted);font-size:.85rem;">← العودة للموقع</a>
    </div>
</div>
</body>
</html>
