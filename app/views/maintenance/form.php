<div class="card">
<?= errors_box($errors) ?>
<form method="post" class="form-grid">
    <?= csrf_field() ?>
    <div class="full"><label>السيارة *</label>
        <select name="car_id" required><option value="">—</option>
            <?php foreach ($cars as $c): ?><option value="<?= $c['id'] ?>" <?= selected($m['car_id'] ?? '', $c['id']) ?>><?= e(Car::label($c)) ?></option><?php endforeach; ?></select></div>
    <div><label>نوع الصيانة *</label><input name="type" required list="mtypes" value="<?= val($m, 'type') ?>">
        <datalist id="mtypes"><option>تغيير زيت وفلاتر</option><option>إطارات</option><option>فرامل</option><option>تكييف</option><option>كهرباء</option><option>سمكرة ودهان</option><option>صيانة دورية شاملة</option></datalist></div>
    <div><label>التكلفة</label><input type="number" step="any" min="0" name="cost" value="<?= val($m, 'cost', 0) ?>"></div>
    <div><label>تاريخ الصيانة *</label><input type="date" name="maintenance_date" required value="<?= val($m, 'maintenance_date') ?>"></div>
    <div><label>العداد</label><input type="number" min="0" name="mileage" value="<?= val($m, 'mileage') ?>"></div>
    <div><label>موعد الصيانة القادمة</label><input type="date" name="next_due_date" value="<?= val($m, 'next_due_date') ?>"></div>
    <div><label>الحالة</label><select name="status"><?php foreach (Labels::options('maintenance_status') as $k => $v): ?><option value="<?= $k ?>" <?= selected($m['status'] ?? 'scheduled', $k) ?>><?= $v ?></option><?php endforeach; ?></select></div>
    <div class="full"><label>الوصف</label><textarea name="description" rows="2"><?= val($m, 'description') ?></textarea></div>
    <div class="full"><label class="check"><input type="checkbox" name="set_car_status" value="1" checked> تحديث حالة السيارة تلقائياً (قيد التنفيذ ← بالصيانة، منتهية ← متاحة)</label></div>
    <div class="full"><button class="btn btn-primary">💾 حفظ</button> <a class="btn btn-light" href="<?= url('maintenance/index') ?>">إلغاء</a></div>
</form>
</div>
