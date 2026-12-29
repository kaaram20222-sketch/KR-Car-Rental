<div class="grid-2 wide-first">
<div class="card">
    <h2>بياناتك</h2>
    <?= errors_box($errors) ?>
    <form method="post" class="form-grid" action="<?= url('booking/book', ['car_id' => $car['id'], 'start_date' => $start, 'end_date' => $end]) ?>">
        <?= csrf_field() ?>
        <div><label>الاسم الكامل *</label><input name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>"></div>
        <div><label>رقم الهاتف *</label><input name="phone" required value="<?= e($_POST['phone'] ?? '') ?>"></div>
        <div><label>رقم الهوية *</label><input name="national_id" required value="<?= e($_POST['national_id'] ?? '') ?>"></div>
        <div><label>رقم رخصة القيادة *</label><input name="license_number" required value="<?= e($_POST['license_number'] ?? '') ?>"></div>
        <div><label>البريد الإلكتروني</label><input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
        <div><label>العنوان</label><input name="address" value="<?= e($_POST['address'] ?? '') ?>"></div>
        <div class="full"><label>خدمات إضافية</label><div class="checks">
            <?php foreach ($extras as $x): ?><label class="check"><input type="checkbox" name="extras[]" value="<?= $x['id'] ?>" <?= in_array($x['id'], $_POST['extras'] ?? []) ? 'checked' : '' ?>>
                <?= e($x['name']) ?> <small class="muted">(<?= money($x['price']) ?> <?= Labels::get('price_type', $x['price_type'])[0] ?>)</small></label><?php endforeach; ?>
        </div></div>
        <div class="full"><label>ملاحظات</label><textarea name="notes" rows="2"><?= e($_POST['notes'] ?? '') ?></textarea></div>
        <div class="full"><button class="btn btn-primary btn-block">إرسال طلب الحجز</button></div>
    </form>
</div>
<div class="card">
    <?php if ($car['image']): ?><img class="detail-img" src="<?= e($car['image']) ?>" alt=""><?php endif; ?>
    <h3><?= e($car['brand'] . ' ' . $car['model'] . ' ' . $car['year']) ?></h3>
    <table class="kv">
        <tr><th>الاستلام</th><td><?= e($start) ?></td></tr>
        <tr><th>الإرجاع</th><td><?= e($end) ?></td></tr>
        <tr><th>عدد الأيام</th><td><?= $quote['days'] ?></td></tr>
        <tr class="total"><th>سعر الإيجار</th><td><?= money($quote['base']) ?></td></tr>
    </table>
    <p class="muted">* الخدمات الإضافية تُضاف للسعر. يُطلب مبلغ تأمين عند الاستلام يُعاد عند إرجاع السيارة سليمة. سيتواصل معك الموظف لتأكيد الحجز.</p>
</div>
</div>
