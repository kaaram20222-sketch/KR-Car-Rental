<div class="grid-2">
<div class="card">
    <?php if ($customer['is_blacklisted']): ?>
        <div class="alert alert-danger">⛔ هذا الزبون في القائمة السوداء<?= $customer['blacklist_reason'] ? ': ' . e($customer['blacklist_reason']) : '' ?></div>
    <?php endif; ?>
    <table class="kv">
        <tr><th>الهاتف</th><td><?= e($customer['phone']) ?></td></tr>
        <tr><th>رقم الهوية</th><td><?= e($customer['national_id']) ?></td></tr>
        <tr><th>رقم الرخصة</th><td><?= e($customer['license_number'] ?? '—') ?></td></tr>
        <tr><th>البريد</th><td><?= e($customer['email'] ?? '—') ?></td></tr>
        <tr><th>العنوان</th><td><?= e($customer['address'] ?? '—') ?></td></tr>
        <tr><th>تاريخ التسجيل</th><td><?= e($customer['created_at']) ?></td></tr>
    </table>
    <?php if ($customer['license_image']): ?><p><b>صورة الرخصة:</b></p><img class="detail-img" src="<?= e($customer['license_image']) ?>" alt=""><?php endif; ?>
    <div class="actions">
        <?php if (!$customer['is_blacklisted']): ?><a class="btn btn-primary" href="<?= url('rentals/create', ['customer_id' => $customer['id']]) ?>">حجز جديد</a><?php endif; ?>
        <a class="btn btn-light" href="<?= url('customers/edit', ['id' => $customer['id']]) ?>">تعديل</a>
        <?= post_button('customers/delete', ['id' => $customer['id']], 'حذف') ?>
    </div>
    <hr>
    <?php if ($customer['is_blacklisted']): ?>
        <?= post_button('customers/blacklist', ['id' => $customer['id']], 'إزالة من القائمة السوداء', 'btn-success', null) ?>
    <?php else: ?>
        <form method="post" action="<?= url('customers/blacklist') ?>" class="inline-form" onsubmit="return confirm('إضافة الزبون للقائمة السوداء؟')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= $customer['id'] ?>">
            <input name="reason" placeholder="سبب الإضافة للقائمة السوداء">
            <button class="btn btn-sm btn-danger">⛔ إضافة للقائمة السوداء</button>
        </form>
    <?php endif; ?>
</div>
<div class="card"><h3>سجل الإيجارات</h3>
    <table><tr><th>العقد</th><th>السيارة</th><th>من</th><th>إلى</th><th>المبلغ</th><th>الحالة</th></tr>
    <?php foreach ($rentals as $r): ?><tr><td><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a></td>
        <td><?= e($r['brand'] . ' ' . $r['model']) ?></td><td><?= e($r['start_date']) ?></td><td><?= e($r['end_date']) ?></td>
        <td><?= money($r['total_amount']) ?></td><td><?= badge('rental_status', $r['status']) ?></td></tr><?php endforeach; ?>
    </table><?php if (!$rentals): ?><p class="muted">لا يوجد</p><?php endif; ?>
</div>
</div>
