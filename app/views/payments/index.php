<div class="toolbar">
    <form class="filters" method="get">
        <input type="hidden" name="route" value="payments/index">
        <label>من <input type="date" name="from" value="<?= e($_GET['from'] ?? '') ?>"></label>
        <label>إلى <input type="date" name="to" value="<?= e($_GET['to'] ?? '') ?>"></label>
        <select name="type"><option value="">كل الأنواع</option>
            <?php foreach (Labels::options('payment_type') as $k => $v): ?><option value="<?= $k ?>" <?= selected($_GET['type'] ?? '', $k) ?>><?= $v ?></option><?php endforeach; ?></select>
        <button class="btn btn-light">عرض</button>
    </form>
</div>
<div class="card">
<table>
    <tr><th>التاريخ</th><th>العقد</th><th>الزبون</th><th>النوع</th><th>الطريقة</th><th>المبلغ</th><th>الموظف</th></tr>
    <?php $sum = 0; foreach ($payments as $p): if ($p['type'] === 'payment') $sum += $p['amount']; ?>
    <tr><td><?= e($p['paid_at']) ?></td><td><a href="<?= url('rentals/show', ['id' => $p['rental_id']]) ?>"><?= e($p['contract_no']) ?></a></td>
        <td><?= e($p['full_name']) ?></td><td><?= badge('payment_type', $p['type']) ?></td><td><?= badge('payment_method', $p['method']) ?></td>
        <td><?= money($p['amount']) ?></td><td><?= e($p['user_name'] ?? '') ?></td></tr>
    <?php endforeach; ?>
    <tr class="total"><th colspan="5">مجموع دفعات الإيجار</th><th colspan="2"><?= money($sum) ?></th></tr>
</table>
</div>
