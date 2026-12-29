<h1 class="doc-title">عقد إيجار سيارة</h1>
<div class="doc-meta"><span>رقم العقد: <b><?= e($r['contract_no']) ?></b></span><span>تاريخ التحرير: <?= e(substr($r['created_at'], 0, 10)) ?></span></div>

<h3>أولاً: بيانات المستأجر</h3>
<table class="bordered">
    <tr><th>الاسم</th><td><?= e($r['full_name']) ?></td><th>الهاتف</th><td><?= e($r['phone']) ?></td></tr>
    <tr><th>رقم الهوية</th><td><?= e($r['national_id']) ?></td><th>رقم الرخصة</th><td><?= e($r['license_number']) ?></td></tr>
</table>

<h3>ثانياً: بيانات السيارة</h3>
<table class="bordered">
    <tr><th>السيارة</th><td><?= e($r['brand'] . ' ' . $r['model'] . ' ' . $r['year']) ?></td><th>اللوحة</th><td><?= e($r['plate_number']) ?></td></tr>
    <tr><th>اللون</th><td><?= e($r['color']) ?></td><th>العداد عند التسليم</th><td><?= $r['start_mileage'] !== null ? number_format($r['start_mileage']) . ' كم' : '..........' ?></td></tr>
    <tr><th>الوقود عند التسليم</th><td><?= $r['fuel_out'] ? Labels::get('fuel_level', $r['fuel_out'])[0] : '..........' ?></td><th>الحالة</th><td><?= e($r['condition_out'] ?: '..........') ?></td></tr>
</table>

<h3>ثالثاً: مدة الإيجار والمبالغ</h3>
<table class="bordered">
    <tr><th>من تاريخ</th><td><?= e($r['start_date']) ?></td><th>إلى تاريخ</th><td><?= e($r['end_date']) ?></td></tr>
    <tr><th>عدد الأيام</th><td><?= PricingService::days($r['start_date'], $r['end_date']) ?></td><th>الإيجار الأساسي</th><td><?= money($r['base_amount']) ?></td></tr>
    <tr><th>الخدمات الإضافية</th><td colspan="3"><?= $extras ? e(implode('، ', array_column($extras, 'name'))) . ' — ' . money($r['extras_amount']) : 'لا يوجد' ?></td></tr>
    <tr><th>الخصم</th><td><?= money($r['discount']) ?></td><th>الإجمالي</th><td><b><?= money($r['total_amount']) ?></b></td></tr>
    <tr><th>مبلغ التأمين</th><td colspan="3"><?= money($r['deposit']) ?> (يُعاد عند إرجاع السيارة سليمة)</td></tr>
</table>

<h3>رابعاً: الشروط</h3>
<p class="terms"><?= nl2br(e(setting('contract_terms'))) ?></p>
<p class="terms">في حال التأخير عن موعد الإرجاع تُحتسب غرامة عن كل يوم تأخير تعادل <?= e(setting('late_fee_multiplier', 1.5)) ?> × السعر اليومي.</p>

<div class="signatures">
    <div>توقيع المستأجر<br><br>..........................</div>
    <div>توقيع الموظف<br><?= e($r['user_name'] ?? '') ?><br>..........................</div>
    <div>ختم الشركة<br><br>..........................</div>
</div>
