<div class="toolbar">
    <form class="filters" method="get">
        <input type="hidden" name="route" value="cars/index">
        <input name="q" placeholder="بحث بالماركة أو الموديل أو اللوحة" value="<?= e($_GET['q'] ?? '') ?>">
        <select name="status"><option value="">كل الحالات</option>
            <?php foreach (Labels::options('car_status') as $k => $v): ?><option value="<?= $k ?>" <?= selected($_GET['status'] ?? '', $k) ?>><?= $v ?></option><?php endforeach; ?>
        </select>
        <select name="branch_id"><option value="">كل الفروع</option>
            <?php foreach ($branches as $b): ?><option value="<?= $b['id'] ?>" <?= selected($_GET['branch_id'] ?? '', $b['id']) ?>><?= e($b['name']) ?></option><?php endforeach; ?>
        </select>
        <button class="btn btn-light">بحث</button>
    </form>
    <a class="btn btn-primary" href="<?= url('cars/create') ?>">➕ إضافة سيارة</a>
</div>

<div class="cards-grid">
<?php foreach ($cars as $c): ?>
    <div class="car-card">
        <div class="car-img"><?php if ($c['image']): ?><img src="<?= e($c['image']) ?>" alt=""><?php else: ?><span>🚗</span><?php endif; ?></div>
        <div class="car-body">
            <div class="car-title"><?= e($c['brand'] . ' ' . $c['model']) ?> <small><?= e($c['year']) ?></small></div>
            <div class="muted"><?= e($c['plate_number']) ?> • <?= e($c['branch_name'] ?? '—') ?></div>
            <div><?= badge('car_status', $c['status']) ?>
                <?php if ($c['next_booking']): ?><span class="badge badge-orange">حجز قادم: <?= e($c['next_booking']) ?></span><?php endif; ?></div>
            <div class="price"><?= money($c['daily_price']) ?> <small>/ يوم</small></div>
            <div class="actions">
                <a class="btn btn-sm btn-light" href="<?= url('cars/show', ['id' => $c['id']]) ?>">التفاصيل</a>
                <a class="btn btn-sm btn-light" href="<?= url('cars/edit', ['id' => $c['id']]) ?>">تعديل</a>
                <a class="btn btn-sm btn-primary" href="<?= url('rentals/create', ['car_id' => $c['id']]) ?>">حجز</a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (!$cars): ?><div class="card empty">لا توجد سيارات مطابقة.</div><?php endif; ?>
</div>
