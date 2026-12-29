<?php
$user  = Auth::user();
$route = $_GET['route'] ?? 'dashboard/index';
$section = explode('/', $route)[0];
// عناصر القائمة الجانبية: [المسار, الأيقونة, النص, الصلاحية المطلوبة]
$menu = [
    ['dashboard/index',   '🏠', 'لوحة التحكم', null],
    ['rentals/index',     '📋', 'الحجوزات والعقود', 'rentals.manage'],
    ['cars/index',        '🚗', 'السيارات', 'cars.manage'],
    ['customers/index',   '👤', 'الزبائن', 'customers.manage'],
    ['payments/index',    '💰', 'الدفعات', 'payments.manage'],
    ['maintenance/index', '🔧', 'الصيانة', 'maintenance.manage'],
    ['reports/index',     '📊', 'التقارير', 'reports.view'],
    ['extras/index',      '➕', 'الخدمات الإضافية', 'settings.manage'],
    ['branches/index',    '🏢', 'الفروع', 'settings.manage'],
    ['users/index',       '👥', 'المستخدمون', 'users.manage'],
    ['settings/index',    '⚙️', 'الإعدادات واللوغو', 'settings.manage'],
];
$f = flash();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? '') ?> | <?= e(setting('company_name', 'تأجير السيارات')) ?></title>
    <link rel="icon" href="<?= e(logo_url()) ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>:root { --primary: <?= e(setting('primary_color', '#1e5aa8')) ?>; }</style>
</head>
<body>
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <img src="<?= e(logo_url()) ?>" alt="logo">
        <span><?= e(setting('company_name', 'تأجير السيارات')) ?></span>
    </div>
    <nav>
        <?php foreach ($menu as [$r, $icon, $label, $perm]): ?>
            <?php if ($perm === null || Auth::can($perm)): ?>
                <a href="<?= url($r) ?>" class="<?= explode('/', $r)[0] === $section ? 'active' : '' ?>">
                    <span class="ico"><?= $icon ?></span><?= $label ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
        <a href="<?= url('booking/index') ?>" target="_blank"><span class="ico">🌐</span>بوابة الحجز للزبائن</a>
    </nav>
</aside>
<div class="main">
    <header class="topbar">
        <button class="menu-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
        <h1><?= e($title ?? '') ?></h1>
        <div class="user-box">
            <span>👤 <?= e($user['name']) ?> <small>(<?= e($user['role_label']) ?>)</small></span>
            <a href="<?= url('auth/logout') ?>" class="btn btn-sm btn-light">خروج</a>
        </div>
    </header>
    <main class="content">
        <?php if ($f): ?>
            <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
