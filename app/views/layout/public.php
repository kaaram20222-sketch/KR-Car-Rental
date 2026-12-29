<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(setting('company_name')) ?></title>
    <link rel="icon" href="<?= e(logo_url()) ?>">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>:root { --primary: <?= e(setting('primary_color', '#1e5aa8')) ?>; }</style>
</head>
<body class="public-page">
<header class="public-header">
    <a href="<?= url('booking/index') ?>" class="brand">
        <img src="<?= e(logo_url()) ?>" alt="logo">
        <span><?= e(setting('company_name')) ?></span>
    </a>
    <span class="muted">📞 <?= e(setting('company_phone')) ?></span>
</header>
<main class="public-content">
    <?= $content ?>
</main>
<footer class="public-footer">© <?= date('Y') ?> <?= e(setting('company_name')) ?> — <?= e(setting('company_address')) ?></footer>
</body>
</html>
