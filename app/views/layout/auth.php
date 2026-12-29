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
<body class="auth-page">
    <?= $content ?>
</body>
</html>
