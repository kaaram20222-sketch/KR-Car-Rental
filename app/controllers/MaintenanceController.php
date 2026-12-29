<?php
class MaintenanceController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('maintenance.manage');
        $this->view('maintenance/index', [
            'title' => 'الصيانة',
            'items' => Maintenance::search($_GET),
            'cars'  => Car::all('brand, model'),
        ]);
    }

    public function create(): void { $this->form(null); }

    public function edit(): void
    {
        $m = Maintenance::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->form($m);
    }

    private function form(?array $m): void
    {
        $this->requirePermission('maintenance.manage');
        $errors = [];
        if ($this->isPost()) {
            $this->verifyCsrf();
            $data = $_POST;
            if (empty($data['car_id']))           $errors[] = 'اختاري السيارة.';
            if (trim($data['type'] ?? '') === '') $errors[] = 'نوع الصيانة مطلوب.';
            if (empty($data['maintenance_date'])) $errors[] = 'تاريخ الصيانة مطلوب.';
            if (!in_array($data['status'] ?? '', Labels::keys('maintenance_status'), true)) $errors[] = 'حالة غير صحيحة.';
            if (!$errors) {
                if ($m) Maintenance::update($m['id'], $data); else Maintenance::create($data);
                $this->syncCarStatus((int) $data['car_id'], $data['status'], !empty($data['set_car_status']));
                flash('تم حفظ سجل الصيانة.');
                $this->redirect('maintenance/index');
            }
            $m = array_merge($m ?? [], $data);
        }
        $this->view('maintenance/form', [
            'title'  => isset($m['id']) ? 'تعديل صيانة' : 'تسجيل صيانة',
            'm'      => $m ?? ['car_id' => $_GET['car_id'] ?? '', 'maintenance_date' => today(), 'status' => 'scheduled'],
            'errors' => $errors,
            'cars'   => Car::all('brand, model'),
        ]);
    }

    /** تحديث حالة السيارة تلقائياً حسب حالة الصيانة (إذا لم تكن مؤجرة) */
    private function syncCarStatus(int $carId, string $status, bool $enabled): void
    {
        if (!$enabled) return;
        $car = Car::find($carId);
        if (!$car || $car['status'] === 'rented') return;
        if ($status === 'in_progress') Car::update($carId, ['status' => 'maintenance']);
        if ($status === 'done' && $car['status'] === 'maintenance') Car::update($carId, ['status' => 'available']);
    }

    public function delete(): void
    {
        $this->requirePermission('maintenance.manage');
        if (!$this->isPost()) $this->redirect('maintenance/index');
        $this->verifyCsrf();
        Maintenance::delete((int) ($_POST['id'] ?? 0));
        flash('تم حذف السجل.');
        $this->redirect('maintenance/index');
    }
}
