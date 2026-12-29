<section class="hero">
    <h1>احجز سيارتك بسهولة 🚗</h1>
    <form class="search-box" method="get">
        <input type="hidden" name="route" value="booking/index">
        <label>تاريخ الاستلام<input type="date" name="start_date" min="<?= today() ?>" value="<?= e($start) ?>"></label>
        <label>تاريخ الإرجاع<input type="date" name="end_date" min="<?= today() ?>" value="<?= e($end) ?>"></label>
        <label>الفرع<select name="branch_id"><option value="">كل الفروع</option>
            <?php foreach ($branches as $b): ?><option value="<?= $b['id'] ?>" <?= selected($_GET['branch_id'] ?? '', $b['id']) ?>><?= e($b['name']) ?></option><?php endforeach; ?></select></label>
        <button class="btn btn-primary">🔍 بحث</button>
    </form>
</section>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<?php if (!$error): ?><p class="muted"><?= count($cars) ?> سيارة متاحة لمدة <?= $days ?> يوم</p><?php endif; ?>
<div class="cards-grid">
<?php foreach ($cars as $c): $q = PricingService::basePrice($c, $days); ?>
    <div class="car-card">
        <div class="car-img"><?php if ($c['image']): ?><img src="<?= e($c['image']) ?>" alt=""><?php else: ?><span>🚗</span><?php endif; ?></div>
        <div class="car-body">
            <div class="car-title"><?= e($c['brand'] . ' ' . $c['model']) ?> <small><?= e($c['year']) ?></small></div>
            <div class="muted">👥 <?= e($c['seats']) ?> • ⛽ <?= e($c['fuel_type']) ?> • ⚙️ <?= e($c['transmission']) ?></div>
            <div class="muted">📍 <?= e($c['branch_name'] ?? '') ?></div>
            <div class="price"><?= money($c['daily_price']) ?> <small>/ يوم</small></div>
            <div>الإجمالي لـ <?= $days ?> يوم: <b><?= money($q) ?></b></div>
            <a class="btn btn-primary btn-block" href="<?= url('booking/book', ['car_id' => $c['id'], 'start_date' => $start, 'end_date' => $end]) ?>">احجز الآن</a>
        </div>
    </div>
<?php endforeach; ?>
</div>
