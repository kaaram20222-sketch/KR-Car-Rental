<div class="card">
<?= errors_box($errors) ?>
<form method="post" enctype="multipart/form-data" class="form-grid">
    <?= csrf_field() ?>
    <div><label>الاسم الكامل *</label><input name="full_name" required value="<?= val($customer, 'full_name') ?>"></div>
    <div><label>الهاتف *</label><input name="phone" required value="<?= val($customer, 'phone') ?>"></div>
    <div><label>رقم الهوية *</label><input name="national_id" required value="<?= val($customer, 'national_id') ?>"></div>
    <div><label>رقم رخصة القيادة</label><input name="license_number" value="<?= val($customer, 'license_number') ?>"></div>
    <div><label>البريد الإلكتروني</label><input type="email" name="email" value="<?= val($customer, 'email') ?>"></div>
    <div><label>العنوان</label><input name="address" value="<?= val($customer, 'address') ?>"></div>
    <div class="full"><label>صورة رخصة القيادة</label><input type="file" name="license_image" accept="image/*">
        <?php if (!empty($customer['license_image'])): ?><img class="thumb" src="<?= e($customer['license_image']) ?>" alt=""><?php endif; ?></div>
    <div class="full"><button class="btn btn-primary">💾 حفظ</button> <a class="btn btn-light" href="<?= url('customers/index') ?>">إلغاء</a></div>
</form>
</div>
