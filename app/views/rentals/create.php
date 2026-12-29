<div class="grid-2 wide-first">
<div class="card">
    <?= errors_box($errors) ?>
    <form method="post" id="rental-form" class="form-grid" data-quote-url="<?= url('rentals/quote') ?>">
        <?= csrf_field() ?>
        <div class="full"><label>الزبون *</label>
            <div class="row-inline">
                <select name="customer_id" required>
                    <option value="">— اختاري الزبون —</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= selected($data['customer_id'], $c['id']) ?> <?= $c['is_blacklisted'] ? 'disabled' : '' ?>>
                            <?= e($c['full_name'] . ' — ' . $c['phone'] . ' — ' . $c['national_id']) ?><?= $c['is_blacklisted'] ? ' ⛔ (قائمة سوداء)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <a class="btn btn-light" href="<?= url('customers/create', ['back' => 'rental']) ?>">➕ زبون جديد</a>
            </div>
        </div>
        <div class="full"><label>السيارة *</label>
            <select name="car_id" required>
                <option value="">— اختاري السيارة —</option>
                <?php foreach ($cars as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= selected($data['car_id'], $c['id']) ?>>
                        <?= e(Car::label($c)) ?> — <?= number_format($c['daily_price']) ?>/يوم (<?= Labels::get('car_status', $c['status'])[0] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div><label>تاريخ الاستلام *</label><input type="date" name="start_date" required value="<?= e($data['start_date']) ?>"></div>
        <div><label>تاريخ الإرجاع *</label><input type="date" name="end_date" required value="<?= e($data['end_date']) ?>"></div>
        <div><label>مبلغ التأمين</label><input type="number" step="any" min="0" name="deposit" value="<?= e($data['deposit']) ?>"></div>
        <div><label>خصم</label><input type="number" step="any" min="0" name="discount" value="<?= e($data['discount']) ?>"></div>
        <div class="full"><label>الخدمات الإضافية</label>
            <div class="checks">
            <?php foreach ($extras as $x): ?>
                <label class="check"><input type="checkbox" name="extras[]" value="<?= $x['id'] ?>" <?= in_array($x['id'], $data['extras'] ?? []) ? 'checked' : '' ?>>
                    <?= e($x['name']) ?> <small class="muted">(<?= money($x['price']) ?> <?= Labels::get('price_type', $x['price_type'])[0] ?>)</small></label>
            <?php endforeach; ?>
            </div>
        </div>
        <div class="full"><label>ملاحظات</label><textarea name="notes" rows="2"><?= e($data['notes'] ?? '') ?></textarea></div>
        <div class="full"><button class="btn btn-primary">💾 تأكيد الحجز</button></div>
    </form>
</div>
<div class="card quote-box" id="quote">
    <h3>💵 ملخص السعر</h3>
    <p class="muted">اختاري السيارة والتواريخ لعرض السعر.</p>
</div>
</div>
