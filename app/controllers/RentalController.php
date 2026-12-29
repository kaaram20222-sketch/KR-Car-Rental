<?php
class RentalController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('rentals.manage');
        $this->view('rentals/index', ['title' => 'الحجوزات والعقود', 'rentals' => Rental::search($_GET)]);
    }

    public function show(): void
    {
        $this->requirePermission('rentals.manage');
        $r = $this->findOr404((int) ($_GET['id'] ?? 0));
        $this->view('rentals/show', [
            'title'    => 'عقد ' . $r['contract_no'],
            'r'        => $r,
            'extras'   => Rental::extras($r['id']),
            'payments' => Payment::forRental($r['id']),
            'car'      => Car::find($r['car_id']),
        ]);
    }

    public function create(): void
    {
        $this->requirePermission('rentals.manage');
        $errors = [];
        $data = array_merge([
            'customer_id' => $_GET['customer_id'] ?? '',
            'car_id'      => $_GET['car_id'] ?? '',
            'start_date'  => today(),
            'end_date'    => date('Y-m-d', strtotime('+3 days')),
            'deposit'     => setting('default_deposit', 0),
            'discount'    => 0,
        ], $_POST);

        if ($this->isPost()) {
            $this->verifyCsrf();
            try {
                $id = RentalService::create($data, $_POST['extras'] ?? [], 'office', Auth::id());
                flash('تم إنشاء الحجز بنجاح.');
                $this->redirect('rentals/show', ['id' => $id]);
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }
        $this->view('rentals/create', [
            'title'     => 'حجز جديد',
            'data'      => $data,
            'errors'    => $errors,
            'customers' => Database::fetchAll('SELECT id, full_name, phone, national_id, is_blacklisted FROM customers ORDER BY full_name'),
            'cars'      => Database::fetchAll("SELECT * FROM cars WHERE status NOT IN ('out_of_service') ORDER BY brand, model"),
            'extras'    => Extra::active(),
        ]);
    }

    /** حساب السعر مباشرة أثناء تعبئة النموذج (AJAX → JSON) */
    public function quote(): void
    {
        $this->requirePermission('rentals.manage');
        header('Content-Type: application/json; charset=utf-8');
        $car = Car::find((int) ($_GET['car_id'] ?? 0));
        $start = $_GET['start_date'] ?? ''; $end = $_GET['end_date'] ?? '';
        if (!$car || !$start || !$end || $end < $start) { echo json_encode(['ok' => false]); return; }
        $q = PricingService::quote($car, $start, $end, (array) ($_GET['extras'] ?? []), (float) ($_GET['discount'] ?? 0));
        $q['ok'] = true;
        $q['available'] = Car::isAvailable($car['id'], $start, $end);
        $q['currency'] = setting('currency', 'ل.س');
        echo json_encode($q, JSON_UNESCAPED_UNICODE);
    }

    public function confirm(): void
    {
        $this->action(fn($r) => RentalService::confirm($r), 'تم تأكيد الطلب.');
    }

    public function cancel(): void
    {
        $this->action(fn($r) => RentalService::cancel($r), 'تم إلغاء الحجز.');
    }

    public function handover(): void
    {
        $this->action(fn($r) => RentalService::handover($r, $_POST, Auth::id()), 'تم تسليم السيارة للزبون.');
    }

    public function returnCar(): void
    {
        $this->action(fn($r) => RentalService::returnCar($r, $_POST, Auth::id()), 'تم استلام السيارة وإغلاق العقد.');
    }

    /** تنفيذ إجراء على حجز مع معالجة الأخطاء بشكل موحّد */
    private function action(callable $fn, string $success): void
    {
        $this->requirePermission('rentals.manage');
        if (!$this->isPost()) $this->redirect('rentals/index');
        $this->verifyCsrf();
        $r = Rental::find((int) ($_POST['id'] ?? 0)) ?? $this->notFound();
        try {
            $fn($r);
            flash($success);
        } catch (RuntimeException $e) {
            flash($e->getMessage(), 'danger');
        }
        $this->redirect('rentals/show', ['id' => $r['id']]);
    }

    public function printContract(): void
    {
        $this->requirePermission('rentals.manage');
        $r = $this->findOr404((int) ($_GET['id'] ?? 0));
        $this->view('rentals/print', ['title' => 'عقد ' . $r['contract_no'], 'r' => $r, 'extras' => Rental::extras($r['id'])], 'print');
    }

    public function invoice(): void
    {
        $this->requirePermission('rentals.manage');
        $r = $this->findOr404((int) ($_GET['id'] ?? 0));
        $this->view('rentals/invoice', [
            'title' => 'فاتورة ' . $r['contract_no'], 'r' => $r,
            'extras' => Rental::extras($r['id']), 'payments' => Payment::forRental($r['id']),
        ], 'print');
    }

    private function findOr404(int $id): array
    {
        return Rental::findFull($id) ?? $this->notFound();
    }
}
