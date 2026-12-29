<div class="grid-2">
    <div class="card">
        <?php if ($car['image']): ?><img class="detail-img" src="<?= e($car['image']) ?>" alt=""><?php endif; ?>
        <table class="kv">
            <tr><th>الحالة</th><td><?= badge('car_status', $car['status']) ?></td></tr>
            <tr><th>رقم اللوحة</th><td><?= e($car['plate_number']) ?></td></tr>
            <tr><th>اللون / المقاعد</th><td><?= e($car['color']) ?> / <?= e($car['seats']) ?></td></tr>
            <tr><th>الوقود / الناقل</th><td><?= e($car['fuel_type']) ?> / <?= e($car['transmission']) ?></td></tr>
            <tr><th>العداد</th><td><?= number_format($car['mileage']) ?> كم</td></tr>
            <tr><th>الأسعار</th><td>يومي <?= money($car['daily_price']) ?> • أسبوعي <?= $car['weekly_price'] ? money($car['weekly_price']) : '—' ?> • شهري <?= $car['monthly_price'] ? money($car['monthly_price']) : '—' ?></td></tr>
            <tr><th>انتهاء التأمين</th><td><?= e($car['insurance_expiry'] ?? '—') ?></td></tr>
            <tr><th>انتهاء الترخيص</th><td><?= e($car['license_expiry'] ?? '—') ?></td></tr>
            <tr><th>ملاحظات</th><td><?= nl2br(e($car['notes'])) ?></td></tr>
        </table>
        <div class="actions">
            <a class="btn btn-primary" href="<?= url('rentals/create', ['car_id' => $car['id']]) ?>">حجز</a>
            <a class="btn btn-light" href="<?= url('cars/edit', ['id' => $car['id']]) ?>">تعديل</a>
            <a class="btn btn-light" href="<?= url('maintenance/create', ['car_id' => $car['id']]) ?>">تسجيل صيانة</a>
            <?= post_button('cars/delete', ['id' => $car['id']], 'حذف') ?>
        </div>
    </div>
    <div>
        <div class="card"><h3>سجل الإيجار</h3>
            <table><tr><th>العقد</th><th>الزبون</th><th>من</th><th>إلى</th><th>الحالة</th></tr>
            <?php foreach ($rentals as $r): ?><tr><td><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a></td>
                <td><?= e($r['full_name']) ?></td><td><?= e($r['start_date']) ?></td><td><?= e($r['end_date']) ?></td><td><?= badge('rental_status', $r['status']) ?></td></tr><?php endforeach; ?>
            </table><?php if (!$rentals): ?><p class="muted">لا يوجد</p><?php endif; ?>
        </div>
        <div class="card"><h3>سجل الصيانة</h3>
            <table><tr><th>التاريخ</th><th>النوع</th><th>التكلفة</th><th>الحالة</th></tr>
            <?php foreach ($maintenance as $m): ?><tr><td><?= e($m['maintenance_date']) ?></td><td><?= e($m['type']) ?></td>
                <td><?= money($m['cost']) ?></td><td><?= badge('maintenance_status', $m['status']) ?></td></tr><?php endforeach; ?>
            </table><?php if (!$maintenance): ?><p class="muted">لا يوجد</p><?php endif; ?>
        </div>
    </div>
</div>
