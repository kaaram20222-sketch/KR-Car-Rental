<?php
class CustomerController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('customers.manage');
        $this->view('customers/index', ['title' => 'الزبائن', 'customers' => Customer::search($_GET)]);
    }

    public function show(): void
    {
        $this->requirePermission('customers.manage');
        $c = Customer::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->view('customers/show', [
            'title'    => $c['full_name'],
            'customer' => $c,
            'rentals'  => Rental::search(['customer_id' => $c['id']]),
        ]);
    }

    public function create(): void { $this->form(null); }

    public function edit(): void
    {
        $c = Customer::find((int) ($_GET['id'] ?? 0)) ?? $this->notFound();
        $this->form($c);
    }

    private function form(?array $c): void
    {
        $this->requirePermission('customers.manage');
        $errors = [];
        if ($this->isPost()) {
            $this->verifyCsrf();
            $data = $_POST;
            unset($data['is_blacklisted'], $data['blacklist_reason']); // تُدار من زر القائمة السوداء
            foreach (['full_name' => 'الاسم', 'phone' => 'الهاتف', 'national_id' => 'رقم الهوية'] as $f => $label) {
                if (trim($data[$f] ?? '') === '') $errors[] = "حقل $label مطلوب.";
            }
            if (!empty($data['national_id']) && Customer::nationalIdTaken(trim($data['national_id']), (int) ($c['id'] ?? 0))) {
                $errors[] = 'رقم الهوية مسجّل لزبون آخر.';
            }
            if (!$errors) {
                try {
                    if ($img = upload_image('license_image', 'licenses')) {
                        delete_upload($c['license_image'] ?? null);
                        $data['license_image'] = $img;
                    }
                    if ($c) { Customer::update($c['id'], $data); $id = $c['id']; flash('تم تعديل بيانات الزبون.'); }
                    else    { $id = Customer::create($data); flash('تمت إضافة الزبون.'); }
                    // العودة لصفحة الحجز إذا جاء منها
                    if (!empty($_GET['back']) && $_GET['back'] === 'rental') $this->redirect('rentals/create', ['customer_id' => $id]);
                    $this->redirect('customers/show', ['id' => $id]);
                } catch (RuntimeException $e) {
                    $errors[] = $e->getMessage();
                }
            }
            $c = array_merge($c ?? [], $data);
        }
        $this->view('customers/form', [
            'title' => isset($c['id']) ? 'تعديل زبون' : 'إضافة زبون', 'customer' => $c, 'errors' => $errors,
        ]);
    }

    /** إضافة/إزالة من القائمة السوداء */
    public function blacklist(): void
    {
        $this->requirePermission('customers.manage');
        if (!$this->isPost()) $this->redirect('customers/index');
        $this->verifyCsrf();
        $c = Customer::find((int) ($_POST['id'] ?? 0)) ?? $this->notFound();
        $on = !$c['is_blacklisted'];
        Customer::update($c['id'], ['is_blacklisted' => (int) $on, 'blacklist_reason' => $on ? ($_POST['reason'] ?? '') : '']);
        flash($on ? 'تمت إضافة الزبون للقائمة السوداء.' : 'تمت إزالة الزبون من القائمة السوداء.', $on ? 'danger' : 'success');
        $this->redirect('customers/show', ['id' => $c['id']]);
    }

    public function delete(): void
    {
        $this->requirePermission('customers.manage');
        if (!$this->isPost()) $this->redirect('customers/index');
        $this->verifyCsrf();
        $c = Customer::find((int) ($_POST['id'] ?? 0)) ?? $this->notFound();
        if (Customer::hasRentals($c['id'])) {
            flash('لا يمكن حذف زبون له حجوزات سابقة.', 'danger');
        } else {
            Customer::delete($c['id']);
            delete_upload($c['license_image']);
            flash('تم حذف الزبون.');
        }
        $this->redirect('customers/index');
    }
}
