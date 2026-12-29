<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) $this->redirect('dashboard/index');
        $error = null;
        if ($this->isPost()) {
            $this->verifyCsrf();
            if (Auth::attempt($_POST['username'] ?? '', $_POST['password'] ?? '')) {
                $this->redirect('dashboard/index');
            }
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
        }
        $this->view('auth/login', ['title' => 'تسجيل الدخول', 'error' => $error], 'auth');
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: index.php');
        exit;
    }
}
