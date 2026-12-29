<div class="grid-2 wide-first">
<div class="card">
<table>
    <tr><th>الفرع</th><th>العنوان</th><th>الهاتف</th><th>السيارات</th><th></th></tr>
    <?php foreach ($branches as $b): ?>
    <tr><td><?= e($b['name']) ?></td><td><?= e($b['address']) ?></td><td><?= e($b['phone']) ?></td><td><?= $b['cars_count'] ?></td>
        <td class="actions"><a class="btn btn-sm btn-light" href="<?= url('branches/index', ['id' => $b['id']]) ?>">تعديل</a>
            <?= post_button('branches/delete', ['id' => $b['id']], 'حذف') ?></td></tr>
    <?php endforeach; ?>
</table>
</div>
<div class="card">
    <h3><?= $edit ? 'تعديل فرع' : 'إضافة فرع' ?></h3>
    <form method="post" action="<?= url('branches/save') ?>">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= val($edit, 'id') ?>">
        <label>اسم الفرع</label><input name="name" required value="<?= val($edit, 'name') ?>">
        <label>العنوان</label><input name="address" value="<?= val($edit, 'address') ?>">
        <label>الهاتف</label><input name="phone" value="<?= val($edit, 'phone') ?>">
        <button class="btn btn-primary">💾 حفظ</button>
        <?php if ($edit): ?><a class="btn btn-light" href="<?= url('branches/index') ?>">إلغاء</a><?php endif; ?>
    </form>
</div>
</div>
