<?php $bal = Rental::balance($r); $late = $r['status'] === 'active' && $r['end_date'] < today(); ?>
<div class="toolbar">
    <div><?= badge('rental_status', $r['status']) ?> <?= badge('source', $r['source']) ?>
        <?php if ($late): ?><span class="badge badge-red">متأخر <?= days_between($r['end_date'], today()) ?> يوم</span><?php endif; ?></div>
    <div class="actions">
        <a class="btn btn-light" target="_blank" href="<?= url('rentals/print', ['id' => $r['id']]) ?>">🖨️ طباعة العقد</a>
        <a class="btn btn-light" target="_blank" href="<?= url('rentals/invoice', ['id' => $r['id']]) ?>">🧾 الفاتورة</a>
        <?php if ($r['status'] === 'pending'): ?>
            <?= post_button('rentals/confirm', ['id' => $r['id']], '✅ تأكيد الطلب', 'btn-success', null) ?>
        <?php endif; ?>
        <?php if (in_array($r['status'], ['pending', 'reserved'])): ?>
            <?= post_button('rentals/cancel', ['id' => $r['id']], '✖ إلغاء الحجز', 'btn-danger', 'تأكيد إلغاء الحجز؟') ?>
        <?php endif; ?>
    </div>
</div>

<?php if ($r['is_blacklisted']): ?><div class="alert alert-danger">⛔ تنبيه: الزبون في القائمة السوداء.</div><?php endif; ?>

<div class="grid-2">
<div class="card">
    <h3>📝 تفاصيل العقد</h3>
    <table class="kv">
        <tr><th>الزبون</th><td><a href="<?= url('customers/show', ['id' => $r['customer_id']]) ?>"><?= e($r['full_name']) ?></a> — <?= e($r['phone']) ?></td></tr>
        <tr><th>السيارة</th><td><a href="<?= url('cars/show', ['id' => $r['car_id']]) ?>"><?= e($r['brand'] . ' ' . $r['model'] . ' ' . $r['year']) ?></a> — <?= e($r['plate_number']) ?></td></tr>
        <tr><th>الفترة</th><td><?= e($r['start_date']) ?> ← <?= e($r['end_date']) ?> (<?= PricingService::days($r['start_date'], $r['end_date']) ?> يوم)</td></tr>
        <?php if ($r['actual_return_date']): ?><tr><th>تاريخ الإرجاع الفعلي</th><td><?= e($r['actual_return_date']) ?></td></tr><?php endif; ?>
        <tr><th>الفرع / الموظف</th><td><?= e($r['branch_name'] ?? '—') ?> / <?= e($r['user_name'] ?? 'أونلاين') ?></td></tr>
        <?php if ($r['start_mileage'] !== null): ?>
        <tr><th>عند التسليم</th><td>العداد <?= number_format($r['start_mileage']) ?> كم • الوقود <?= Labels::get('fuel_level', $r['fuel_out'])[0] ?><br><small><?= nl2br(e($r['condition_out'])) ?></small></td></tr>
        <?php endif; ?>
        <?php if ($r['end_mileage'] !== null): ?>
        <tr><th>عند الإرجاع</th><td>العداد <?= number_format($r['end_mileage']) ?> كم (<?= number_format($r['end_mileage'] - $r['start_mileage']) ?> كم مقطوعة) • الوقود <?= Labels::get('fuel_level', $r['fuel_in'])[0] ?><br><small><?= nl2br(e($r['condition_in'])) ?></small></td></tr>
        <?php endif; ?>
        <tr><th>ملاحظات</th><td><?= nl2br(e($r['notes'])) ?></td></tr>
    </table>
</div>

<div class="card">
    <h3>💵 الحساب</h3>
    <table class="kv">
        <tr><th>الإيجار الأساسي</th><td><?= money($r['base_amount']) ?></td></tr>
        <?php foreach ($extras as $x): ?><tr><th>+ <?= e($x['name']) ?></th><td><?= money($x['total']) ?></td></tr><?php endforeach; ?>
        <?php if ($r['late_fee'] > 0): ?><tr><th>+ غرامة تأخير</th><td class="text-danger"><?= money($r['late_fee']) ?></td></tr><?php endif; ?>
        <?php if ($r['damage_fee'] > 0): ?><tr><th>+ أضرار</th><td class="text-danger"><?= money($r['damage_fee']) ?></td></tr><?php endif; ?>
        <?php if ($r['discount'] > 0): ?><tr><th>− خصم</th><td class="text-success"><?= money($r['discount']) ?></td></tr><?php endif; ?>
        <tr class="total"><th>الإجمالي</th><td><?= money($r['total_amount']) ?></td></tr>
        <tr><th>المدفوع</th><td class="text-success"><?= money($r['paid']) ?></td></tr>
        <tr class="total"><th><?= $bal >= 0 ? 'المتبقي' : 'مستحق للزبون' ?></th><td class="<?= $bal > 0 ? 'text-danger' : 'text-success' ?>"><?= money(abs($bal)) ?></td></tr>
        <tr><th>التأمين</th><td><?= money($r['deposit']) ?> — <?= badge('deposit_status', $r['deposit_status']) ?></td></tr>
    </table>
</div>
</div>

<?php if ($r['status'] === 'reserved'): ?>
<div class="card">
    <h3>🔑 تسليم السيارة للزبون</h3>
    <form method="post" action="<?= url('rentals/handover') ?>" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <div><label>عداد الكيلومترات</label><input type="number" name="start_mileage" min="0" value="<?= e($car['mileage']) ?>" required></div>
        <div><label>مستوى الوقود</label><select name="fuel_out"><?php foreach (Labels::options('fuel_level') as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select></div>
        <div><label>طريقة دفع التأمين (<?= money($r['deposit']) ?>)</label><select name="deposit_method"><?php foreach (Labels::options('payment_method') as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select></div>
        <div class="full"><label>حالة السيارة عند التسليم (خدوش، ملاحظات)</label><textarea name="condition_out" rows="2" placeholder="مثال: خدش صغير على الباب الخلفي الأيمن"></textarea></div>
        <div class="full"><button class="btn btn-success">✅ تأكيد التسليم</button></div>
    </form>
</div>
<?php endif; ?>

<?php if ($r['status'] === 'active'): ?>
<div class="card">
    <h3>↩️ استلام السيارة من الزبون</h3>
    <form method="post" action="<?= url('rentals/return') ?>" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
        <div><label>تاريخ الإرجاع الفعلي</label><input type="date" name="actual_return_date" value="<?= today() ?>" required></div>
        <div><label>عداد الكيلومترات (≥ <?= number_format($r['start_mileage']) ?>)</label><input type="number" name="end_mileage" min="<?= (int) $r['start_mileage'] ?>" required></div>
        <div><label>مستوى الوقود</label><select name="fuel_in"><?php foreach (Labels::options('fuel_level') as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select></div>
        <div><label>رسوم أضرار (إن وجدت)</label><input type="number" step="any" min="0" name="damage_fee" value="0"></div>
        <?php if ($r['deposit_status'] === 'held'): ?>
        <div><label>مبلغ التأمين (<?= money($r['deposit']) ?>)</label>
            <select name="deposit_action"><option value="returned">إعادته للزبون</option><option value="deducted">خصمه من المستحقات</option></select></div>
        <?php endif; ?>
        <div class="full"><label>حالة السيارة عند الإرجاع</label><textarea name="condition_in" rows="2"></textarea></div>
        <div class="full muted">غرامة التأخير تُحسب تلقائياً: أيام التأخير × السعر اليومي × <?= e(setting('late_fee_multiplier', 1.5)) ?></div>
        <div class="full"><button class="btn btn-success">✅ تأكيد الاستلام وإغلاق العقد</button></div>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <h3>💰 الدفعات</h3>
    <table>
        <tr><th>التاريخ</th><th>النوع</th><th>الطريقة</th><th>المبلغ</th><th>الموظف</th><th>ملاحظات</th><th></th></tr>
        <?php foreach ($payments as $p): ?>
        <tr><td><?= e($p['paid_at']) ?></td><td><?= badge('payment_type', $p['type']) ?></td><td><?= badge('payment_method', $p['method']) ?></td>
            <td><?= money($p['amount']) ?></td><td><?= e($p['user_name'] ?? '') ?></td><td><?= e($p['notes']) ?></td>
            <td><?= $p['type'] === 'payment' ? post_button('payments/delete', ['id' => $p['id']], 'حذف') : '' ?></td></tr>
        <?php endforeach; ?>
    </table>
    <?php if (!$payments): ?><p class="muted">لا توجد دفعات بعد.</p><?php endif; ?>
    <?php if ($r['status'] !== 'cancelled' && Auth::can('payments.manage')): ?>
    <form method="post" action="<?= url('payments/store') ?>" class="inline-form">
        <?= csrf_field() ?><input type="hidden" name="rental_id" value="<?= $r['id'] ?>">
        <input type="number" step="any" min="1" name="amount" placeholder="المبلغ" value="<?= $bal > 0 ? $bal : '' ?>" required>
        <select name="method"><?php foreach (Labels::options('payment_method') as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select>
        <input name="notes" placeholder="ملاحظة (اختياري)">
        <button class="btn btn-primary">➕ تسجيل دفعة</button>
    </form>
    <?php endif; ?>
</div>
