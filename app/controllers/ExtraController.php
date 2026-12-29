<?php
class ExtraController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('settings.manage');
        $edit = isset($_GET['id']) ? Extra::find((int) $_GET['id']) : null;
        $this->view('extras/index', ['title' => 'الخدمات الإضافية', 'extras' => Extra::all('id'), 'edit' => $edit]);
    }

    public function save(): void
    {
        $this->requirePermission('settings.manage');
        if (!$this->isPost()) $this->redirect('extras/index');
        $this->verifyCsrf();
        $data = [
            'name'       => trim($_POST['name'] ?? ''),
            'price'      => (float) ($_POST['price'] ?? 0),
            'price_type' => in_array($_POST['price_type'] ?? '', Labels::keys('price_type'), true) ? $_POST['price_type'] : 'per_day',
            'is_active'  => isset($_POST['is_active']) ? 1 : 0,
        ];
        if ($data['name'] === '' || $data['price'] < 0) {
            flash('يرجى إدخال اسم وسعر صحيحين.', 'danger');
        } else {
            $id = (int) ($_POST['id'] ?? 0);
            $id ? Extra::update($id, $data) : Extra::create($data);
            flash('تم حفظ الخدمة.');
        }
        $this->redirect('extras/index');
    }

    public function delete(): void
    {
        $this->requirePermission('settings.manage');
        if (!$this->isPost()) $this->redirect('extras/index');
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        if (Extra::isUsed($id)) {
            Extra::update($id, ['is_active' => 0]);
            flash('الخدمة مستخدمة في حجوزات سابقة، تم تعطيلها بدلاً من حذفها.', 'warning');
        } else {
            Extra::delete($id);
            flash('تم حذف الخدمة.');
        }
        $this->redirect('extras/index');
    }
}
