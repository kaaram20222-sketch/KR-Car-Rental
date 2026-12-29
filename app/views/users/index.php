<div class="toolbar"><span></span><a class="btn btn-primary" href="<?= url('users/create') ?>">➕ إضافة مستخدم</a></div>
<div class="card">
<table>
    <tr><th>الاسم</th><th>اسم المستخدم</th><th>الدور</th><th>الفرع</th><th>الحالة</th><th></th></tr>
    <?php foreach ($users as $u): ?>
    <tr><td><?= e($u['name']) ?></td><td><?= e($u['username']) ?></td><td><?= e($u['role_label']) ?></td><td><?= e($u['branch_name'] ?? '—') ?></td>
        <td><?= $u['is_active'] ? '<span class="badge badge-green">نشط</span>' : '<span class="badge badge-gray">معطّل</span>' ?></td>
        <td class="actions"><a class="btn btn-sm btn-light" href="<?= url('users/edit', ['id' => $u['id']]) ?>">تعديل</a>
            <?= post_button('users/toggle', ['id' => $u['id']], $u['is_active'] ? 'تعطيل' : 'تفعيل', $u['is_active'] ? 'btn-danger' : 'btn-success') ?></td></tr>
    <?php endforeach; ?>
</table>
</div>
