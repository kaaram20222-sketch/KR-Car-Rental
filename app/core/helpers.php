<?php
/**
 * دوال مساعدة عامة تُستخدم في كل المشروع.
 */

function config(string $key)
{
    static $config = null;
    if ($config === null) $config = require BASE_PATH . '/config/config.php';
    return $config[$key] ?? null;
}

/** حماية النصوص قبل عرضها (منع XSS) */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $route, array $params = []): string
{
    $params = array_merge(['route' => $route], $params);
    return 'index.php?' . http_build_query($params);
}

/** قراءة إعداد من جدول settings (مع تخزين مؤقت) */
function setting(string $key, $default = '')
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (Database::fetchAll('SELECT setting_key, setting_value FROM settings') as $r) {
                $cache[$r['setting_key']] = $r['setting_value'];
            }
        } catch (Throwable $e) { /* قبل التثبيت */ }
    }
    return ($cache[$key] ?? '') !== '' ? $cache[$key] : $default;
}

/** رابط اللوغو: المرفوع من الإعدادات أو اللوغو الافتراضي */
function logo_url(): string
{
    $logo = setting('logo');
    if ($logo && is_file(PUBLIC_PATH . '/' . $logo)) return $logo;
    return 'assets/img/logo-default.svg';
}

function money($amount): string
{
    return number_format((float) $amount, 0) . ' ' . e(setting('currency', 'ل.س'));
}

function flash(?string $message = null, string $type = 'success')
{
    if ($message !== null) {
        $_SESSION['_flash'] = ['msg' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return $f;
}

function csrf_field(): string
{
    if (empty($_SESSION['_token'])) $_SESSION['_token'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="_token" value="' . $_SESSION['_token'] . '">';
}

/** يعيد القيمة من المصفوفة أو الافتراضي (مفيد لنماذج الإضافة/التعديل) */
function val(?array $row, string $key, $default = '')
{
    return e($row[$key] ?? $default);
}

function selected($a, $b): string
{
    return (string) $a === (string) $b ? 'selected' : '';
}

/**
 * رفع صورة بأمان. يعيد المسار النسبي أو null.
 * @throws RuntimeException عند وجود خطأ
 */
function upload_image(string $field, string $folder): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('فشل رفع الملف.');
    if ($f['size'] > config('app')['upload_max']) throw new RuntimeException('حجم الصورة أكبر من المسموح.');

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/svg+xml' => 'svg'];
    $mime = mime_content_type($f['tmp_name']);
    if (!isset($allowed[$mime])) throw new RuntimeException('نوع الملف غير مسموح (JPG, PNG, WEBP, SVG فقط).');
    if ($mime === 'image/svg+xml' && $folder !== 'logo') throw new RuntimeException('صيغة SVG مسموحة للوغو فقط.');

    $name = $folder . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];
    $relative = "uploads/$folder/$name";
    if (!move_uploaded_file($f['tmp_name'], PUBLIC_PATH . '/' . $relative)) {
        throw new RuntimeException('تعذّر حفظ الملف.');
    }
    return $relative;
}

/** حذف ملف مرفوع سابقاً */
function delete_upload(?string $path): void
{
    if ($path && str_starts_with($path, 'uploads/') && is_file(PUBLIC_PATH . '/' . $path)) {
        unlink(PUBLIC_PATH . '/' . $path);
    }
}

/** شارة ملوّنة لحالة ما — كل الحالات معرّفة في Labels */
function badge(string $group, ?string $value): string
{
    [$text, $color] = Labels::get($group, $value);
    return '<span class="badge badge-' . $color . '">' . e($text) . '</span>';
}

function days_between(string $from, string $to): int
{
    return (int) (new DateTime($from))->diff(new DateTime($to))->format('%r%a');
}

function today(): string
{
    return date('Y-m-d');
}

/** صندوق أخطاء التحقق */
function errors_box(array $errors): string
{
    if (!$errors) return '';
    $li = implode('', array_map(fn($x) => '<li>' . e($x) . '</li>', $errors));
    return '<div class="alert alert-danger"><ul>' . $li . '</ul></div>';
}

/** زر حذف/إجراء يرسل POST مع تأكيد */
function post_button(string $route, array $fields, string $label, string $class = 'btn-danger', ?string $confirm = 'هل أنت متأكدة؟'): string
{
    $inputs = csrf_field();
    foreach ($fields as $k => $v) $inputs .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    $onsubmit = $confirm ? ' onsubmit="return confirm(\'' . e($confirm) . '\')"' : '';
    return '<form method="post" action="' . url($route) . '" class="inline"' . $onsubmit . '>' . $inputs .
           '<button class="btn btn-sm ' . $class . '">' . $label . '</button></form>';
}
