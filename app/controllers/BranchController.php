<?php
class BranchController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('settings.manage');
        $edit = isset($_GET['id']) ? Branch::find((int) $_GET['id']) : null;
        $branches = Database::fetchAll('SELECT b.*, (SELECT COUNT(*) FROM cars c WHERE c.branch_id = b.id) cars_count FROM branches b ORDER BY b.id');
        $this->view('branches/index', ['title' => 'الفروع', 'branches' => $branches, 'edit' => $edit]);
    }

    public function save(): void
    {
        $this->requirePermission('settings.manage');
        if (!$this->isPost()) $this->redirect('branches/index');
        $this->verifyCsrf();
        if (trim($_POST['name'] ?? '') === '') {
            flash('اسم الفرع مطلوب.', 'danger');
        } else {
            $id = (int) ($_POST['id'] ?? 0);
            $id ? Branch::update($id, $_POST) : Branch::create($_POST);
            flash('تم حفظ الفرع.');
        }
        $this->redirect('branches/index');
    }

    public function delete(): void
    {
        $this->requirePermission('settings.manage');
        if (!$this->isPost()) $this->redirect('branches/index');
        $this->verifyCsrf();
        Branch::delete((int) ($_POST['id'] ?? 0)); // السيارات والمستخدمون يصبح فرعهم NULL تلقائياً
        flash('تم حذف الفرع.');
        $this->redirect('branches/index');
    }
}
