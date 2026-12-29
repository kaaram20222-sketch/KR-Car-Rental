<?php
/**
 * بوابة الزبون: تصفح السيارات المتاحة والحجز أونلاين بدون تسجيل دخول.
 * الطلب يُسجّل بحالة "طلب أونلاين" وينتظر تأكيد الموظف.
 */
class BookingController extends Controller
{
    public function index(): void
    {
        $start = $_GET['start_date'] ?? today();
        $end   = $_GET['end_date']   ?? date('Y-m-d', strtotime('+3 days'));
        $error = null; $cars = [];
        if ($start < today() || $end < $start) {
            $error = 'يرجى اختيار تواريخ صحيحة.';
        } else {
            $cars = Car::availableBetween($start, $end, !empty($_GET['branch_id']) ? (int) $_GET['branch_id'] : null);
        }
        $this->view('booking/index', [
            'title' => 'احجز سيارتك', 'cars' => $cars, 'start' => $start, 'end' => $end, 'error' => $error,
            'days' => PricingService::days($start, max($start, $end)), 'branches' => Branch::all('name'),
        ], 'public');
    }

    public function book(): void
    {
        $car = Car::find((int) ($_REQUEST['car_id'] ?? 0)) ?? $this->notFound();
        $start = $_REQUEST['start_date'] ?? today();
        $end   = $_REQUEST['end_date'] ?? today();
        $errors = [];
        if ($this->isPost()) {
            $this->verifyCsrf();
            foreach (['full_name' => 'الاسم', 'phone' => 'الهاتف', 'national_id' => 'رقم الهوية', 'license_number' => 'رقم رخصة القيادة'] as $f => $l) {
                if (trim($_POST[$f] ?? '') === '') $errors[] = "حقل $l مطلوب.";
            }
            if (!$errors) {
                try {
                    $customer = Customer::findByNationalId(trim($_POST['national_id']));
                    $customerId = $customer ? $customer['id'] : Customer::create(array_intersect_key($_POST,
                        array_flip(['full_name', 'phone', 'national_id', 'license_number', 'email', 'address'])));
                    $id = RentalService::create([
                        'customer_id' => $customerId, 'car_id' => $car['id'],
                        'start_date' => $start, 'end_date' => $end, 'notes' => $_POST['notes'] ?? null,
                    ], $_POST['extras'] ?? [], 'online');
                    $_SESSION['last_booking'] = $id;
                    $this->redirect('booking/success');
                } catch (RuntimeException $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }
        $this->view('booking/book', [
            'title' => 'إتمام الحجز', 'car' => $car, 'start' => $start, 'end' => $end, 'errors' => $errors,
            'quote' => PricingService::quote($car, $start, max($start, $end)), 'extras' => Extra::active(),
        ], 'public');
    }

    public function success(): void
    {
        $r = isset($_SESSION['last_booking']) ? Rental::findFull((int) $_SESSION['last_booking']) : null;
        if (!$r) $this->redirect('booking/index');
        $this->view('booking/success', ['title' => 'تم استلام طلبك', 'r' => $r], 'public');
    }
}
