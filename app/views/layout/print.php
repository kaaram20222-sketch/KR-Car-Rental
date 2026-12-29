<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>:root { --primary: <?= e(setting('primary_color', '#1e5aa8')) ?>; }</style>
</head>
<body class="print-page">
<div class="print-actions no-print">
    <button class="btn btn-primary" onclick="window.print()">🖨️ طباعة / حفظ PDF</button>
    <button class="btn btn-light" onclick="history.back()">رجوع</button>
</div>
<div class="sheet">
    <div class="sheet-head">
        <img src="<?= e(logo_url()) ?>" alt="logo">
        <div>
            <h2><?= e(setting('company_name')) ?></h2>
            <div class="muted"><?= e(setting('company_address')) ?> — <?= e(setting('company_phone')) ?></div>
        </div>
    </div>
    <?= $content ?>
</div>
</body>
</html>
