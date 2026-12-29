<?php
/**
 * إعدادات النظام: اسم الشركة، اللوغو، اللون، العملة، الغرامات...
 * لإضافة إعداد جديد: أضيفي اسمه إلى $keys وحقله في الواجهة settings/index.php
 */
class SettingController extends Controller
{
    private array $keys = [
        'company_name', 'company_phone', 'company_address', 'primary_color', 'currency',
        'late_fee_multiplier', 'default_deposit', 'alert_days', 'contract_terms',
    ];

    public function index(): void
    {
        $this->requirePermission('settings.manage');
        $errors = [];
        if ($this->isPost()) {
            $this->verifyCsrf();
            if (trim($_POST['company_name'] ?? '') === '') $errors[] = 'اسم الشركة مطلوب.';
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['primary_color'] ?? '')) $errors[] = 'اللون غير صحيح.';
            if ((float) ($_POST['late_fee_multiplier'] ?? 0) < 0) $errors[] = 'معامل الغرامة غير صحيح.';
            if (!$errors) {
                try {
                    if ($logo = upload_image('logo', 'logo')) {
                        delete_upload(setting('logo'));
                        Setting::set('logo', $logo);
                    }
                    foreach ($this->keys as $k) {
                        if (isset($_POST[$k])) Setting::set($k, trim($_POST[$k]));
                    }
                    flash('تم حفظ الإعدادات.');
                    $this->redirect('settings/index');
                } catch (RuntimeException $e) {
                    $errors[] = $e->getMessage();
                }
            }
        }
        $this->view('settings/index', ['title' => 'الإعدادات', 's' => Setting::all(), 'errors' => $errors]);
    }

    public function removeLogo(): void
    {
        $this->requirePermission('settings.manage');
        if ($this->isPost()) {
            $this->verifyCsrf();
            delete_upload(setting('logo'));
            Setting::set('logo', '');
            flash('تمت إزالة اللوغو والعودة للوغو الافتراضي.');
        }
        $this->redirect('settings/index');
    }
}
