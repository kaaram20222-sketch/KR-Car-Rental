<div class="card narrow center">
    <h1>✅ تم استلام طلب الحجز</h1>
    <p>رقم الطلب: <b><?= e($r['contract_no']) ?></b></p>
    <p><?= e($r['brand'] . ' ' . $r['model']) ?> من <?= e($r['start_date']) ?> إلى <?= e($r['end_date']) ?></p>
    <p>المبلغ التقديري: <b><?= money($r['total_amount']) ?></b></p>
    <p class="muted">سيتواصل معك فريقنا على الرقم <?= e($r['phone']) ?> لتأكيد الحجز.</p>
    <a class="btn btn-primary" href="<?= url('booking/index') ?>">العودة للرئيسية</a>
</div>
