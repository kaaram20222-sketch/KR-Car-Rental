<div class="grid-2 wide-first">
<div class="card">
<table>
    <tr><th>الخدمة</th><th>السعر</th><th>طريقة الحساب</th><th>الحالة</th><th></th></tr>
    <?php foreach ($extras as $x): ?>
    <tr><td><?= e($x['name']) ?></td><td><?= money($x['price']) ?></td><td><?= badge('price_type', $x['price_type']) ?></td>
        <td><?= $x['is_active'] ? '<span class="badge badge-green">مفعّلة</span>' : '<span class="badge badge-gray">معطّلة</span>' ?></td>
        <td class="actions"><a class="btn btn-sm btn-light" href="<?= url('extras/index', ['id' => $x['id']]) ?>">تعديل</a>
            <?= post_button('extras/delete', ['id' => $x['id']], 'حذف') ?></td></tr>
    <?php endforeach; ?>
</table>
</div>
<div class="card">
    <h3><?= $edit ? 'تعديل خدمة' : 'إضافة خدمة جديدة' ?></h3>
    <form method="post" action="<?= url('extras/save') ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= val($edit, 'id') ?>">
        <label>اسم الخدمة</label><input name="name" required value="<?= val($edit, 'name') ?>">
        <label>السعر</label><input type="number" step="any" min="0" name="price" required value="<?= val($edit, 'price') ?>">
        <label>طريقة الحساب</label>
        <select name="price_type"><?php foreach (Labels::options('price_type') as $k => $v): ?><option value="<?= $k ?>" <?= selected($edit['price_type'] ?? 'per_day', $k) ?>><?= $v ?></option><?php endforeach; ?></select>
        <label class="check"><input type="checkbox" name="is_active" value="1" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>> مفعّلة</label>
        <button class="btn btn-primary">💾 حفظ</button>
        <?php if ($edit): ?><a class="btn btn-light" href="<?= url('extras/index') ?>">إلغاء</a><?php endif; ?>
    </form>
</div>
</div>
