<?= errors_box($errors) ?>
<form method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="grid-2">
<div class="card">
    <h3>🎨 هوية المشروع (اللوغو والاسم)</h3>
    <div class="logo-preview">
        <img src="<?= e(logo_url()) ?>" alt="logo" id="logo-preview">
        <div>
            <label>رفع لوغو جديد (PNG, JPG, SVG, WEBP)</label>
            <input type="file" name="logo" accept="image/*" onchange="previewImage(this, 'logo-preview')">
            <p class="muted">يظهر اللوغو تلقائياً في القائمة الجانبية، صفحة الدخول، بوابة الزبائن، العقود والفواتير المطبوعة.</p>
        </div>
    </div>
    <div class="form-grid">
        <div class="full"><label>اسم الشركة / المشروع *</label><input name="company_name" required value="<?= e($s['company_name'] ?? '') ?>"></div>
        <div><label>اللون الأساسي</label><input type="color" name="primary_color" value="<?= e($s['primary_color'] ?? '#1e5aa8') ?>"></div>
        <div><label>الهاتف</label><input name="company_phone" value="<?= e($s['company_phone'] ?? '') ?>"></div>
        <div class="full"><label>العنوان</label><input name="company_address" value="<?= e($s['company_address'] ?? '') ?>"></div>
    </div>
</div>
<div class="card">
    <h3>⚙️ إعدادات العمل</h3>
    <div class="form-grid">
        <div><label>العملة</label><input name="currency" value="<?= e($s['currency'] ?? '') ?>"></div>
        <div><label>مبلغ التأمين الافتراضي</label><input type="number" step="any" min="0" name="default_deposit" value="<?= e($s['default_deposit'] ?? 0) ?>"></div>
        <div><label>معامل غرامة التأخير</label><input type="number" step="0.1" min="0" name="late_fee_multiplier" value="<?= e($s['late_fee_multiplier'] ?? 1.5) ?>">
            <small class="muted">الغرامة اليومية = السعر اليومي × المعامل</small></div>
        <div><label>التنبيه قبل انتهاء الوثائق (أيام)</label><input type="number" min="1" name="alert_days" value="<?= e($s['alert_days'] ?? 30) ?>"></div>
        <div class="full"><label>شروط العقد (تُطبع على العقد)</label><textarea name="contract_terms" rows="5"><?= e($s['contract_terms'] ?? '') ?></textarea></div>
    </div>
</div>
</div>
<button class="btn btn-primary">💾 حفظ الإعدادات</button>
</form>
<?php if (!empty($s['logo'])): ?>
    <br><?= post_button('settings/removeLogo', [], 'إزالة اللوغو والعودة للافتراضي', 'btn-light') ?>
<?php endif; ?>
