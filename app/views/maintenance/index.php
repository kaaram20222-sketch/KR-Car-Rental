<div class="toolbar">
    <form class="filters" method="get">
        <input type="hidden" name="route" value="maintenance/index">
        <select name="car_id"><option value="">كل السيارات</option>
            <?php foreach ($cars as $c): ?><option value="<?= $c['id'] ?>" <?= selected($_GET['car_id'] ?? '', $c['id']) ?>><?= e(Car::label($c)) ?></option><?php endforeach; ?></select>
        <select name="status"><option value="">كل الحالات</option>
            <?php foreach (Labels::options('maintenance_status') as $k => $v): ?><option value="<?= $k ?>" <?= selected($_GET['status'] ?? '', $k) ?>><?= $v ?></option><?php endforeach; ?></select>
        <button class="btn btn-light">بحث</button>
    </form>
    <a class="btn btn-primary" href="<?= url('maintenance/create') ?>">➕ تسجيل صيانة</a>
</div>
<div class="card">
<table>
    <tr><th>التاريخ</th><th>السيارة</th><th>النوع</th><th>التكلفة</th><th>العداد</th><th>الموعد القادم</th><th>الحالة</th><th></th></tr>
    <?php foreach ($items as $m): ?>
    <tr><td><?= e($m['maintenance_date']) ?></td><td><?= e($m['brand'] . ' ' . $m['model'] . ' — ' . $m['plate_number']) ?></td>
        <td><?= e($m['type']) ?></td><td><?= money($m['cost']) ?></td><td><?= $m['mileage'] ? number_format($m['mileage']) : '—' ?></td>
        <td><?= e($m['next_due_date'] ?? '—') ?></td><td><?= badge('maintenance_status', $m['status']) ?></td>
        <td class="actions"><a class="btn btn-sm btn-light" href="<?= url('maintenance/edit', ['id' => $m['id']]) ?>">تعديل</a>
            <?= post_button('maintenance/delete', ['id' => $m['id']], 'حذف') ?></td></tr>
    <?php endforeach; ?>
</table>
<?php if (!$items): ?><p class="muted">لا توجد سجلات.</p><?php endif; ?>
</div>
