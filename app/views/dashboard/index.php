<div class="stats">
    <div class="stat"><div class="stat-num"><?= $carsTotal ?></div><div>إجمالي السيارات</div></div>
    <div class="stat green"><div class="stat-num"><?= $carStats['available'] ?? 0 ?></div><div>متاحة</div></div>
    <div class="stat blue"><div class="stat-num"><?= $carStats['rented'] ?? 0 ?></div><div>مؤجرة</div></div>
    <div class="stat orange"><div class="stat-num"><?= $carStats['maintenance'] ?? 0 ?></div><div>بالصيانة</div></div>
    <div class="stat purple"><div class="stat-num"><?= $rentalStats['pending'] ?? 0 ?></div><div>طلبات أونلاين</div></div>
    <div class="stat"><div class="stat-num"><?= $customers ?></div><div>الزبائن</div></div>
</div>

<?php if (Auth::can('reports.view')): ?>
<div class="stats">
    <div class="stat green wide"><div class="stat-num"><?= money($todayRevenue) ?></div><div>إيرادات اليوم</div></div>
    <div class="stat blue wide"><div class="stat-num"><?= money($monthRevenue) ?></div><div>إيرادات هذا الشهر</div></div>
</div>
<?php endif; ?>

<div class="quick-actions">
    <a class="btn btn-primary" href="<?= url('rentals/create') ?>">➕ حجز جديد</a>
    <a class="btn btn-light" href="<?= url('customers/create') ?>">👤 زبون جديد</a>
    <a class="btn btn-light" href="<?= url('cars/create') ?>">🚗 سيارة جديدة</a>
</div>

<div class="grid-2">
    <div class="card">
        <h3>⚠️ عقود متأخرة عن الإرجاع</h3>
        <?php if (!$overdue): ?><p class="muted">لا يوجد 👍</p><?php else: ?>
        <table><tr><th>العقد</th><th>الزبون</th><th>السيارة</th><th>تاريخ الإرجاع</th><th>تأخير</th></tr>
            <?php foreach ($overdue as $r): ?>
            <tr class="row-danger"><td><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a></td>
                <td><?= e($r['full_name']) ?><br><small><?= e($r['phone']) ?></small></td>
                <td><?= e($r['brand'] . ' ' . $r['model']) ?></td><td><?= e($r['end_date']) ?></td>
                <td><?= days_between($r['end_date'], today()) ?> يوم</td></tr>
            <?php endforeach; ?>
        </table><?php endif; ?>
    </div>

    <div class="card">
        <h3>🌐 طلبات أونلاين بانتظار التأكيد</h3>
        <?php if (!$pending): ?><p class="muted">لا يوجد طلبات جديدة</p><?php else: ?>
        <table><tr><th>العقد</th><th>الزبون</th><th>السيارة</th><th>من</th><th>إلى</th></tr>
            <?php foreach ($pending as $r): ?>
            <tr><td><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a></td>
                <td><?= e($r['full_name']) ?></td><td><?= e($r['brand'] . ' ' . $r['model']) ?></td>
                <td><?= e($r['start_date']) ?></td><td><?= e($r['end_date']) ?></td></tr>
            <?php endforeach; ?>
        </table><?php endif; ?>
    </div>

    <div class="card">
        <h3>🔑 تسليمات اليوم (محجوزة وجاهزة)</h3>
        <?php if (!$pickupToday): ?><p class="muted">لا يوجد</p><?php else: ?>
        <ul class="list"><?php foreach ($pickupToday as $r): ?>
            <li><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a> — <?= e($r['full_name']) ?> — <?= e($r['brand'] . ' ' . $r['model'] . ' ' . $r['plate_number']) ?></li>
        <?php endforeach; ?></ul><?php endif; ?>
    </div>

    <div class="card">
        <h3>↩️ إرجاعات متوقعة اليوم</h3>
        <?php if (!$returningToday): ?><p class="muted">لا يوجد</p><?php else: ?>
        <ul class="list"><?php foreach ($returningToday as $r): ?>
            <li><a href="<?= url('rentals/show', ['id' => $r['id']]) ?>"><?= e($r['contract_no']) ?></a> — <?= e($r['full_name']) ?> — <?= e($r['brand'] . ' ' . $r['model'] . ' ' . $r['plate_number']) ?></li>
        <?php endforeach; ?></ul><?php endif; ?>
    </div>

    <div class="card">
        <h3>📄 تأمين/ترخيص ينتهي خلال <?= $alertDays ?> يوم</h3>
        <?php if (!$expiring): ?><p class="muted">لا يوجد</p><?php else: ?>
        <table><tr><th>السيارة</th><th>التأمين</th><th>الترخيص</th></tr>
            <?php foreach ($expiring as $c): ?>
            <tr><td><a href="<?= url('cars/show', ['id' => $c['id']]) ?>"><?= e($c['brand'] . ' ' . $c['model'] . ' — ' . $c['plate_number']) ?></a></td>
                <td class="<?= $c['insurance_expiry'] && $c['insurance_expiry'] <= date('Y-m-d', strtotime("+$alertDays days")) ? 'text-danger' : '' ?>"><?= e($c['insurance_expiry']) ?></td>
                <td class="<?= $c['license_expiry'] && $c['license_expiry'] <= date('Y-m-d', strtotime("+$alertDays days")) ? 'text-danger' : '' ?>"><?= e($c['license_expiry']) ?></td></tr>
            <?php endforeach; ?>
        </table><?php endif; ?>
    </div>

    <div class="card">
        <h3>🔧 صيانة دورية قريبة</h3>
        <?php if (!$maintDue): ?><p class="muted">لا يوجد</p><?php else: ?>
        <table><tr><th>السيارة</th><th>آخر صيانة</th><th>الموعد القادم</th></tr>
            <?php foreach ($maintDue as $m): ?>
            <tr><td><?= e($m['brand'] . ' ' . $m['model'] . ' — ' . $m['plate_number']) ?></td><td><?= e($m['type']) ?></td>
                <td class="text-danger"><?= e($m['next_due_date']) ?></td></tr>
            <?php endforeach; ?>
        </table><?php endif; ?>
    </div>
</div>
