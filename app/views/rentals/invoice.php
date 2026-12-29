<?php $bal = Rental::balance($r); ?>
<h1 class="doc-title">فاتورة</h1>
<div class="doc-meta"><span>رقم العقد: <b><?= e($r['contract_no']) ?></b></span><span>التاريخ: <?= today() ?></span></div>
<table class="bordered">
    <tr><th>الزبون</th><td><?= e($r['full_name']) ?> — <?= e($r['phone']) ?></td></tr>
    <tr><th>السيارة</th><td><?= e($r['brand'] . ' ' . $r['model'] . ' — ' . $r['plate_number']) ?></td></tr>
    <tr><th>الفترة</th><td><?= e($r['start_date']) ?> ← <?= e($r['actual_return_date'] ?? $r['end_date']) ?></td></tr>
</table>
<h3>البنود</h3>
<table class="bordered">
    <tr><th>البند</th><th>المبلغ</th></tr>
    <tr><td>إيجار <?= PricingService::days($r['start_date'], $r['end_date']) ?> يوم</td><td><?= money($r['base_amount']) ?></td></tr>
    <?php foreach ($extras as $x): ?><tr><td><?= e($x['name']) ?></td><td><?= money($x['total']) ?></td></tr><?php endforeach; ?>
    <?php if ($r['late_fee'] > 0): ?><tr><td>غرامة تأخير</td><td><?= money($r['late_fee']) ?></td></tr><?php endif; ?>
    <?php if ($r['damage_fee'] > 0): ?><tr><td>رسوم أضرار</td><td><?= money($r['damage_fee']) ?></td></tr><?php endif; ?>
    <?php if ($r['discount'] > 0): ?><tr><td>خصم</td><td>− <?= money($r['discount']) ?></td></tr><?php endif; ?>
    <tr class="total"><th>الإجمالي</th><th><?= money($r['total_amount']) ?></th></tr>
    <tr><td>المدفوع</td><td><?= money($r['paid']) ?></td></tr>
    <tr class="total"><th><?= $bal >= 0 ? 'المتبقي' : 'مستحق للزبون' ?></th><th><?= money(abs($bal)) ?></th></tr>
</table>
<h3>سجل الدفعات</h3>
<table class="bordered">
    <tr><th>التاريخ</th><th>النوع</th><th>الطريقة</th><th>المبلغ</th></tr>
    <?php foreach ($payments as $p): ?><tr><td><?= e($p['paid_at']) ?></td><td><?= Labels::get('payment_type', $p['type'])[0] ?></td>
        <td><?= Labels::get('payment_method', $p['method'])[0] ?></td><td><?= money($p['amount']) ?></td></tr><?php endforeach; ?>
</table>
<p class="muted center">شكراً لاختياركم <?= e(setting('company_name')) ?></p>
