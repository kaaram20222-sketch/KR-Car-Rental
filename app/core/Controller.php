<?php
/**
 * الكنترولر الأساسي: عرض الواجهات، التحويل، والتحقق من الصلاحيات.
 */
abstract class Controller
{
    /** عرض واجهة داخل القالب العام */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        $viewFile = APP_PATH . "/views/$view.php";
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require APP_PATH . "/views/layout/$layout.php";
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function requireLogin(): void
    {
        if (!Auth::check()) $this->redirect('auth/login');
    }

    protected function requirePermission(string $permission): void
    {
        $this->requireLogin();
        if (!Auth::can($permission)) {
            http_response_code(403);
            $this->view('layout/forbidden', ['title' => 'غير مسموح']);
            exit;
        }
    }

    /** التحقق من رمز الحماية CSRF في كل طلب POST */
    protected function verifyCsrf(): void
    {
        if (($_POST['_token'] ?? '') !== ($_SESSION['_token'] ?? null)) {
            http_response_code(419);
            exit('انتهت صلاحية الصفحة، يرجى إعادة المحاولة.');
        }
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function notFound(): void
    {
        http_response_code(404);
        $this->view('layout/notfound', ['title' => 'غير موجود']);
        exit;
    }
}
