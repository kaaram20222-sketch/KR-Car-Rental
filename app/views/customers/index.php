<div class="toolbar">
    <form class="filters" method="get">
        <input type="hidden" name="route" value="customers/index">
        <input name="q" placeholder="بحث بالاسم أو الهاتف أو الهوية" value="<?= e($_GET['q'] ?? '') ?>">
        <select name="blacklisted"><option value="">الكل</option>
            <option value="0" <?= selected($_GET['blacklisted'] ?? '', '0') ?>>زبائن عاديون</option>
            <option value="1" <?= selected($_GET['blacklisted'] ?? '', '1') ?>>القائمة السوداء</option></select>
        <button class="btn btn-light">بحث</button>
    </form>
    <a class="btn btn-primary" href="<?= url('customers/create') ?>">➕ إضافة زبون</a>
</div>
<div class="card">
<table>
    <tr><th>#</th><th>الاسم</th><th>الهاتف</th><th>رقم الهوية</th><th>رقم الرخصة</th><th>عدد الإيجارات</th><th>الحالة</th><th></th></tr>
    <?php foreach ($customers as $c): ?>
    <tr class="<?= $c['is_blacklisted'] ? 'row-danger' : '' ?>">
        <td><?= $c['id'] ?></td><td><?= e($c['full_name']) ?></td><td><?= e($c['phone']) ?></td>
        <td><?= e($c['national_id']) ?></td><td><?= e($c['license_number']) ?></td><td><?= $c['rentals_count'] ?></td>
        <td><?= $c['is_blacklisted'] ? '<span class="badge badge-red">قائمة سوداء</span>' : '<span class="badge badge-green">نشط</span>' ?></td>
        <td><a class="btn btn-sm btn-light" href="<?= url('customers/show', ['id' => $c['id']]) ?>">عرض</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php if (!$customers): ?><p class="muted">لا يوجد زبائن.</p><?php endif; ?>
</div>
