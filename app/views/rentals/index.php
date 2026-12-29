<div class="toolbar">
    <form class="filters" method="get">
        <input type="hidden" name="route" value="rentals/index">
        <input name="q" placeholder="رقم العقد أو اسم الزبون أو اللوحة" value="<?= e($_GET['q'] ?? '') ?>">
        <select name="status"><option value="">كل الحالات</option>
            <?php foreach (Labels::options('rental_status') as $k => $v): ?><option value="<?= $k ?>" <?= selected($_GET['status'] ?? '', $k) ?>><?= $v ?></option><?php endforeach; ?>
        </select>
        <label class="check"><input type="checkbox" name="overdue" value="1" <?= !empty($_GET['overdue']) ? 'checked' : '' ?>> المتأخرة فقط</label>
        <button class="btn btn-light">بحث</button>
    </form>
    <a class="btn btn-primary" href="<?= url('rentals/create') ?>">➕ حجز جديد</a>
</div>
<div class="card">
<table>
    <tr><th>العقد</th><th>الزبون</th><th>السيارة</th><th>من</th><th>إلى</th><th>الإجمالي</th><th>المتبقي</th><th>المصدر</th><th>الحالة</th></tr>
    <?php foreach ($rentals as $r): $bal = Rental::balance($r);
        $late = $r['status'] === 'active' && $r['end_date'] < today(); ?>
    <tr class="<?= $late ? 'row-danger' : '' ?>">
        <td><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a></td>
        <td><?= e($r['full_name']) ?></td>
        <td><?= e($r['brand'] . ' ' . $r['model']) ?><br><small class="muted"><?= e($r['plate_number']) ?></small></td>
        <td><?= e($r['start_date']) ?></td><td><?= e($r['end_date']) ?><?= $late ? ' <span class="badge badge-red">متأخر</span>' : '' ?></td>
        <td><?= money($r['total_amount']) ?></td>
        <td class="<?= $bal > 0 ? 'text-danger' : 'text-success' ?>"><?= money($bal) ?></td>
        <td><?= badge('source', $r['source']) ?></td>
        <td><?= badge('rental_status', $r['status']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php if (!$rentals): ?><p class="muted">لا توجد حجوزات.</p><?php endif; ?>
</div>
