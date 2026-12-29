<?php
class PaymentController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('payments.manage');
        $payments = Payment::search($_GET);
        $this->view('payments/index', ['title' => 'الدفعات', 'payments' => $payments]);
    }

    public function store(): void
    {
        $this->requirePermission('payments.manage');
        if (!$this->isPost()) $this->redirect('payments/index');
        $this->verifyCsrf();
        $r = Rental::find((int) ($_POST['rental_id'] ?? 0)) ?? $this->notFound();
        $amount = (float) ($_POST['amount'] ?? 0);
        $method = $_POST['method'] ?? 'cash';
        if ($amount <= 0) {
            flash('المبلغ يجب أن يكون أكبر من صفر.', 'danger');
        } elseif (!in_array($method, Labels::keys('payment_method'), true)) {
            flash('طريقة دفع غير صحيحة.', 'danger');
        } elseif ($r['status'] === 'cancelled') {
            flash('لا يمكن الدفع على حجز ملغى.', 'danger');
        } else {
            Payment::create(['rental_id' => $r['id'], 'amount' => $amount, 'method' => $method,
                'type' => 'payment', 'user_id' => Auth::id(), 'notes' => $_POST['notes'] ?? null]);
            flash('تم تسجيل الدفعة.');
        }
        $this->redirect('rentals/show', ['id' => $r['id']]);
    }

    public function delete(): void
    {
        $this->requirePermission('payments.manage');
        if (!$this->isPost()) $this->redirect('payments/index');
        $this->verifyCsrf();
        $p = Payment::find((int) ($_POST['id'] ?? 0)) ?? $this->notFound();
        if ($p['type'] !== 'payment') {
            flash('لا يمكن حذف حركات التأمين يدوياً.', 'danger');
        } else {
            Payment::delete($p['id']);
            flash('تم حذف الدفعة.');
        }
        $this->redirect('rentals/show', ['id' => $p['rental_id']]);
    }
}
