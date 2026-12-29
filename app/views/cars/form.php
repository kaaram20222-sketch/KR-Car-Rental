<div class="card">
<?= errors_box($errors) ?>
<form method="post" enctype="multipart/form-data" class="form-grid">
    <?= csrf_field() ?>
    <div><label>الماركة *</label><input name="brand" required value="<?= val($car, 'brand') ?>" placeholder="كيا"></div>
    <div><label>الموديل *</label><input name="model" required value="<?= val($car, 'model') ?>" placeholder="سيراتو"></div>
    <div><label>سنة الصنع *</label><input type="number" name="year" required value="<?= val($car, 'year', date('Y')) ?>"></div>
    <div><label>رقم اللوحة *</label><input name="plate_number" required value="<?= val($car, 'plate_number') ?>"></div>
    <div><label>اللون</label><input name="color" value="<?= val($car, 'color') ?>"></div>
    <div><label>عدد المقاعد</label><input type="number" name="seats" min="1" value="<?= val($car, 'seats', 5) ?>"></div>
    <div><label>نوع الوقود</label>
        <select name="fuel_type"><?php foreach (['بنزين', 'ديزل', 'هايبرد', 'كهرباء', 'غاز'] as $o): ?><option <?= selected($car['fuel_type'] ?? 'بنزين', $o) ?>><?= $o ?></option><?php endforeach; ?></select></div>
    <div><label>ناقل الحركة</label>
        <select name="transmission"><?php foreach (['أوتوماتيك', 'عادي'] as $o): ?><option <?= selected($car['transmission'] ?? 'أوتوماتيك', $o) ?>><?= $o ?></option><?php endforeach; ?></select></div>
    <div><label>الفرع</label>
        <select name="branch_id"><option value="">—</option><?php foreach ($branches as $b): ?><option value="<?= $b['id'] ?>" <?= selected($car['branch_id'] ?? '', $b['id']) ?>><?= e($b['name']) ?></option><?php endforeach; ?></select></div>
    <div><label>السعر اليومي *</label><input type="number" step="any" min="0" name="daily_price" required value="<?= val($car, 'daily_price') ?>"></div>
    <div><label>السعر الأسبوعي</label><input type="number" step="any" min="0" name="weekly_price" value="<?= val($car, 'weekly_price') ?>" placeholder="اختياري"></div>
    <div><label>السعر الشهري</label><input type="number" step="any" min="0" name="monthly_price" value="<?= val($car, 'monthly_price') ?>" placeholder="اختياري"></div>
    <div><label>عداد الكيلومترات</label><input type="number" min="0" name="mileage" value="<?= val($car, 'mileage', 0) ?>"></div>
    <div><label>الحالة</label>
        <select name="status"><?php foreach (Labels::options('car_status') as $k => $v): ?><option value="<?= $k ?>" <?= selected($car['status'] ?? 'available', $k) ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <div><label>انتهاء التأمين</label><input type="date" name="insurance_expiry" value="<?= val($car, 'insurance_expiry') ?>"></div>
    <div><label>انتهاء الترخيص</label><input type="date" name="license_expiry" value="<?= val($car, 'license_expiry') ?>"></div>
    <div class="full"><label>صورة السيارة</label><input type="file" name="image" accept="image/*">
        <?php if (!empty($car['image'])): ?><img class="thumb" src="<?= e($car['image']) ?>" alt=""><?php endif; ?></div>
    <div class="full"><label>ملاحظات</label><textarea name="notes" rows="2"><?= val($car, 'notes') ?></textarea></div>
    <div class="full"><button class="btn btn-primary">💾 حفظ</button> <a class="btn btn-light" href="<?= url('cars/index') ?>">إلغاء</a></div>
</form>
</div>
