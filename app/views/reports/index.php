<div class="toolbar no-print">
    <form class="filters" method="get">
        <input type="hidden" name="route" value="reports/index">
        <label>من <input type="date" name="from" value="<?= e($from) ?>"></label>
        <label>إلى <input type="date" name="to" value="<?= e($to) ?>"></label>
        <button class="btn btn-light">عرض</button>
    </form>
    <button class="btn btn-light" onclick="window.print()">🖨️ طباعة</button>
</div>

<div class="stats">
    <div class="stat green wide"><div class="stat-num"><?= money($revenue) ?></div><div>الإيرادات</div></div>
    <div class="stat orange wide"><div class="stat-num"><?= money($maintCost) ?></div><div>تكاليف الصيانة</div></div>
    <div class="stat blue wide"><div class="stat-num"><?= money($revenue - $maintCost) ?></div><div>الصافي</div></div>
    <div class="stat wide"><div class="stat-num"><?= $rentalsCount ?></div><div>عدد الحجوزات</div></div>
</div>

<div class="grid-2">
<div class="card"><h3>📈 الإيرادات الشهرية (آخر 12 شهر)</h3>
    <?php $max = max(array_merge([1], array_column($monthly, 'total'))); ?>
    <div class="bars">
    <?php foreach ($monthly as $m): ?>
        <div class="bar-row"><span class="bar-label"><?= e($m['m']) ?></span>
            <div class="bar"><div style="width: <?= round($m['total'] / $max * 100) ?>%"></div></div>
            <span class="bar-val"><?= money($m['total']) ?></span></div>
    <?php endforeach; ?>
    <?php if (!$monthly): ?><p class="muted">لا يوجد بيانات</p><?php endif; ?>
    </div>
</div>
<div class="card"><h3>📅 الإيرادات اليومية للفترة</h3>
    <table><tr><th>اليوم</th><th>المبلغ</th></tr>
    <?php foreach ($daily as $d): ?><tr><td><?= e($d['d']) ?></td><td><?= money($d['total']) ?></td></tr><?php endforeach; ?></table>
    <?php if (!$daily): ?><p class="muted">لا يوجد دفعات في هذه الفترة</p><?php endif; ?>
</div>
<div class="card"><h3>🏆 أكثر السيارات طلباً</h3>
    <table><tr><th>السيارة</th><th>مرات الإيجار</th><th>أيام</th><th>القيمة</th></tr>
    <?php foreach ($topCars as $c): ?><tr><td><?= e($c['brand'] . ' ' . $c['model'] . ' — ' . $c['plate_number']) ?></td>
        <td><?= $c['times'] ?></td><td><?= $c['days'] ?></td><td><?= money($c['income']) ?></td></tr><?php endforeach; ?></table>
</div>
<div class="card"><h3>🚗 السيارات المؤجرة حالياً</h3>
    <table><tr><th>السيارة</th><th>الزبون</th><th>موعد الإرجاع</th></tr>
    <?php foreach ($activeRentals as $r): ?><tr class="<?= $r['end_date'] < today() ? 'row-danger' : '' ?>">
        <td><?= e($r['brand'] . ' ' . $r['model'] . ' — ' . $r['plate_number']) ?></td><td><?= e($r['full_name']) ?></td><td><?= e($r['end_date']) ?></td></tr><?php endforeach; ?></table>
    <?php if (!$activeRentals): ?><p class="muted">لا يوجد</p><?php endif; ?>
</div>
<div class="card full-span"><h3>💸 مبالغ متأخرة على الزبائن</h3>
    <table><tr><th>العقد</th><th>الزبون</th><th>الهاتف</th><th>الإجمالي</th><th>المتبقي</th></tr>
    <?php foreach ($outstanding as $o): ?><tr><td><a href="<?= url('rentals/show', ['id' => $o['id']]) ?>"><?= e($o['contract_no']) ?></a></td>
        <td><?= e($o['full_name']) ?></td><td><?= e($o['phone']) ?></td><td><?= money($o['total_amount']) ?></td><td class="text-danger"><?= money($o['balance']) ?></td></tr><?php endforeach; ?></table>
    <?php if (!$outstanding): ?><p class="muted">لا يوجد مبالغ متأخرة 👍</p><?php endif; ?>
</div>
</div>
