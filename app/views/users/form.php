<div class="card narrow">
<?= errors_box($errors) ?>
<form method="post">
    <?= csrf_field() ?>
    <label>الاسم</label><input name="name" required value="<?= val($u, 'name') ?>">
    <label>اسم المستخدم</label><input name="username" required value="<?= val($u, 'username') ?>">
    <label>كلمة المرور <?= isset($u['id']) ? '<small class="muted">(اتركيها فارغة لعدم التغيير)</small>' : '' ?></label>
    <input type="password" name="password" <?= isset($u['id']) ? '' : 'required' ?> minlength="6">
    <label>الدور</label>
    <select name="role_id"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>" <?= selected($u['role_id'] ?? 2, $r['id']) ?>><?= e($r['label']) ?></option><?php endforeach; ?></select>
    <label>الفرع</label>
    <select name="branch_id"><option value="">—</option><?php foreach ($branches as $b): ?><option value="<?= $b['id'] ?>" <?= selected($u['branch_id'] ?? '', $b['id']) ?>><?= e($b['name']) ?></option><?php endforeach; ?></select>
    <button class="btn btn-primary">💾 حفظ</button> <a class="btn btn-light" href="<?= url('users/index') ?>">إلغاء</a>
</form>
</div>
