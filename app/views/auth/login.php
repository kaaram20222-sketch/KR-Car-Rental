<div class="auth-box">
    <img class="auth-logo" src="<?= e(logo_url()) ?>" alt="logo">
    <h1><?= e(setting('company_name', 'نظام تأجير السيارات')) ?></h1>
    <p class="muted">تسجيل الدخول إلى لوحة الإدارة</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>اسم المستخدم</label>
        <input name="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
        <label>كلمة المرور</label>
        <input type="password" name="password" required>
        <button class="btn btn-primary btn-block">دخول</button>
    </form>
    <a class="small-link" href="<?= url('booking/index') ?>">🌐 الذهاب لبوابة حجز الزبائن</a>
</div>
