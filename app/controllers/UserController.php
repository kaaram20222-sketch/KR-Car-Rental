<?php
class UserController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('users.manage');
        $this->view('users/index', ['title' => 'المستخدمون', 'users' => User::allWithRole()]);
    }

    public function create(): void { $this->form(null); }

    public function edit(): void
    {
        $u = User::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->form($u);
    }

    private function form(?array $u): void
    {
        $this->requirePermission('users.manage');
        $errors = [];
        if ($this->isPost()) {
            $this->verifyCsrf();
            $data = [
                'name'      => trim($_POST['name'] ?? ''),
                'username'  => trim($_POST['username'] ?? ''),
                'role_id'   => (int) ($_POST['role_id'] ?? 0),
                'branch_id' => $_POST['branch_id'] ?? '',
            ];
            $pass = $_POST['password'] ?? '';
            if ($data['name'] === '' || $data['username'] === '') $errors[] = 'الاسم واسم المستخدم مطلوبان.';
            if (User::usernameTaken($data['username'], (int) ($u['id'] ?? 0))) $errors[] = 'اسم المستخدم محجوز.';
            if (!$u && strlen($pass) < 6) $errors[] = 'كلمة المرور 6 أحرف على الأقل.';
            if ($u && $pass !== '' && strlen($pass) < 6) $errors[] = 'كلمة المرور 6 أحرف على الأقل.';
            if (!$errors) {
                if ($pass !== '') $data['password_hash'] = password_hash($pass, PASSWORD_DEFAULT);
                if ($u) User::update($u['id'], $data); else User::create($data);
                flash('تم حفظ المستخدم.');
                $this->redirect('users/index');
            }
            $u = array_merge($u ?? [], $data);
        }
        $this->view('users/form', [
            'title' => isset($u['id']) ? 'تعديل مستخدم' : 'إضافة مستخدم', 'u' => $u, 'errors' => $errors,
            'roles' => User::roles(), 'branches' => Branch::all('name'),
        ]);
    }

    public function toggle(): void
    {
        $this->requirePermission('users.manage');
        if (!$this->isPost()) $this->redirect('users/index');
        $this->verifyCsrf();
        $u = User::find((int) ($_POST['id'] ?? 0)) ?? $this->notFound();
        if ($u['id'] == Auth::id()) {
            flash('لا يمكنك تعطيل حسابك.', 'danger');
        } else {
            User::update($u['id'], ['is_active' => $u['is_active'] ? 0 : 1]);
            flash('تم تحديث حالة المستخدم.');
        }
        $this->redirect('users/index');
    }
}
