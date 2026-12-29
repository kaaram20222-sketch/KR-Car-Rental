<?php
class CarController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('cars.manage');
        $this->view('cars/index', [
            'title'    => 'السيارات',
            'cars'     => Car::search($_GET),
            'branches' => Branch::all('name'),
        ]);
    }

    public function show(): void
    {
        $this->requirePermission('cars.manage');
        $car = Car::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->view('cars/show', [
            'title'       => Car::label($car),
            'car'         => $car,
            'rentals'     => Rental::search(['car_id' => $car['id']]),
            'maintenance' => Maintenance::search(['car_id' => $car['id']]),
        ]);
    }

    public function create(): void { $this->form(null); }

    public function edit(): void
    {
        $car = Car::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->form($car);
    }

    private function form(?array $car): void
    {
        $this->requirePermission('cars.manage');
        $errors = [];
        if ($this->isPost()) {
            $this->verifyCsrf();
            $data = $_POST;
            $errors = $this->validate($data, (int) ($car['id'] ?? 0));
            if (!$errors) {
                try {
                    if ($img = upload_image('image', 'cars')) {
                        delete_upload($car['image'] ?? null);
                        $data['image'] = $img;
                    }
                    if ($car) {
                        Car::update($car['id'], $data);
                        flash('تم تعديل بيانات السيارة.');
                    } else {
                        Car::create($data);
                        flash('تمت إضافة السيارة بنجاح.');
                    }
                    $this->redirect('cars/index');
                } catch (RuntimeException $e) {
                    $errors[] = $e->getMessage();
                }
            }
            $car = array_merge($car ?? [], $data);
        }
        $this->view('cars/form', [
            'title'    => isset($car['id']) ? 'تعديل سيارة' : 'إضافة سيارة',
            'car'      => $car,
            'errors'   => $errors,
            'branches' => Branch::all('name'),
        ]);
    }

    private function validate(array $d, int $id): array
    {
        $e = [];
        foreach (['brand' => 'الماركة', 'model' => 'الموديل', 'year' => 'سنة الصنع', 'plate_number' => 'رقم اللوحة', 'daily_price' => 'السعر اليومي'] as $f => $label) {
            if (trim($d[$f] ?? '') === '') $e[] = "حقل $label مطلوب.";
        }
        if (!empty($d['year']) && ((int) $d['year'] < 1980 || (int) $d['year'] > (int) date('Y') + 1)) $e[] = 'سنة الصنع غير صحيحة.';
        if (!empty($d['daily_price']) && (float) $d['daily_price'] <= 0) $e[] = 'السعر اليومي يجب أن يكون أكبر من صفر.';
        if (!empty($d['plate_number']) && Car::plateTaken(trim($d['plate_number']), $id)) $e[] = 'رقم اللوحة مسجّل مسبقاً.';
        if (!empty($d['status']) && !in_array($d['status'], Labels::keys('car_status'), true)) $e[] = 'حالة غير صحيحة.';
        return $e;
    }

    public function delete(): void
    {
        $this->requirePermission('cars.manage');
        if (!$this->isPost()) $this->redirect('cars/index');
        $this->verifyCsrf();
        $car = Car::find((int) ($_POST['id'] ?? 0)) ?? $this->notFound();
        if (Car::hasRentals($car['id'])) {
            flash('لا يمكن حذف سيارة لها حجوزات سابقة. يمكنك تغيير حالتها إلى "خارج الخدمة".', 'danger');
        } else {
            Car::delete($car['id']);
            delete_upload($car['image']);
            flash('تم حذف السيارة.');
        }
        $this->redirect('cars/index');
    }
}
