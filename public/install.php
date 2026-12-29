<?php
/**
 * مثبّت قاعدة البيانات: ينشئ القاعدة والجداول والبيانات الأولية بضغطة زر.
 * بعد التثبيت يُفضّل حذف هذا الملف.
 */
define('BASE_PATH', dirname(__DIR__));
$config = require BASE_PATH . '/config/config.php';
$db = $config['db'];
$message = null; $ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO("mysql:host={$db['host']};port={$db['port']};charset=utf8mb4", $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db['name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `{$db['name']}`");
        $pdo->exec(file_get_contents(BASE_PATH . '/database/schema.sql'));
        $ok = true;
        $message = 'تم تثبيت قاعدة البيانات بنجاح ✅';
    } catch (PDOException $e) {
        $message = 'خطأ: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تثبيت النظام</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-box">
    <h1>تثبيت نظام تأجير السيارات</h1>
    <?php if ($message): ?>
        <div class="alert alert-<?= $ok ? 'success' : 'danger' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if ($ok): ?>
        <p>بيانات الدخول: <b>admin</b> / <b>123456</b></p>
        <a class="btn btn-primary btn-block" href="index.php">الذهاب لتسجيل الدخول</a>
    <?php else: ?>
        <p>سيتم إنشاء قاعدة البيانات <b><?= htmlspecialchars($db['name']) ?></b> على الخادم <b><?= htmlspecialchars($db['host']) ?></b>.</p>
        <p class="muted">⚠️ إذا كانت القاعدة موجودة سيتم حذف بياناتها وإعادة إنشائها.</p>
        <form method="post"><button class="btn btn-primary btn-block">تثبيت الآن</button></form>
    <?php endif; ?>
</div>
</body>
</html>
